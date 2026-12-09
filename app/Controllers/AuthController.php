<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;
use Config\Services;
use App\Services\AuthentificationService;

class AuthController extends BaseController
{
	private AuthentificationService $authService;

	public function __construct()
	{
		$this->authService = Services::authentification();
	}

	/**
     * Initialise la session pour un enseignant.
     */
    private function startSessionForUser(array $user): void
    {
        $session = session();

        $session->set([
            'connected' => true,
            'code'      => $user['code'],
            'nom'       => $user['nom'],
            'prenom'    => $user['prenom'],
            'email'     => $user['email'],
            'fonction'  => $user['fonction'],
        ]);
    }

    /**
     * Page de login + auto-login via cookie remember_token
     */
    public function login()
    {
        helper(['form', 'cookie']);

        $session = session();

        // Déjà connecté → accueil rattrapage
        if ($session->get('connected'))
		{
            $redirectUrl = session()->getTempdata('redirect_after_login');
            if ($redirectUrl)
			{
                return redirect()->to(site_url($redirectUrl));
            }
            return redirect()->to(site_url('rattrapage'));
        }

        // Auto-login via cookie "remember_token"
		$rememberToken = get_cookie('remember_token');

		if ($rememberToken)
		{
            $user = $this->authService->getParTokenConnexion($rememberToken);

            if ($user)
			{
                $this->startSessionForUser($user);
                $redirectUrl = session()->getTempdata('redirect_after_login');
                if ($redirectUrl)
				{
                    return redirect()->to(site_url($redirectUrl));
                }
                return redirect()->to(site_url('rattrapage'));
            }
        }

        // Simple affichage du formulaire
        return view('auth/login', [
            'error'   => session()->getFlashdata('error'),
            'message' => session()->getFlashdata('message'),
        ]);
    }


	private function updateToken($user): void
	{
		$remember_token  = bin2hex(random_bytes(16));
		$date_expiration = time() + (60 * 60 * 24 * 30);
		setcookie(
			'remember_token',
			$remember_token,
			[
				'expires'  => $date_expiration,
				'path'     => '/',
				'domain'   => '',
				'secure'   => true,
				'httponly' => true,
				'samesite' => 'Lax',
			]
		);

		$this->authService->majTokenRemember($user['code'], $remember_token, $date_expiration);
	}

    public function isConnected()
	{
        $session = session();
        if (!$session->get('connected'))
		{
            return true;
        }
        return false;
    }

    public function isDE(): bool
	{
        $session = session();
        $role    = $session->get('fonction');

        if ($role !== 'DE') { return true; }
        return false;
    }

    public function isENS(): bool
    {
        $session = session();
        $role    = $session->get('fonction');

        if ($role !== 'ENS') { return true; }
        return false;
    }

    /**
     * Traitement du formulaire de login
     */
    public function doLogin()
    {
        helper(['form', 'cookie']);

        $rules = [
            'username' => 'required',
            'password' => 'required',
        ];

        if (! $this->validate($rules))
		{
            return view('auth/login', ['error' => 'Veuillez remplir tous les champs.',]);
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $remember = $this->request->getPost('remember');

        // Login par code OU par email
        $user = $this->authService->getUtilisateur($username);

        if (! $user || ! password_verify($password, $user['motdepasse']))
		{
            return view('auth/login', ['error' => 'Identifiant ou mot de passe incorrect.',]);
        }

        // OK → session
        $this->startSessionForUser($user);

        // "Se souvenir de moi"
        if ($remember)
		{
			$this->updateToken($user);
        } else
		{
            // Supprimer le cookie
            setcookie('remember_token', '', time() - 3600, '/');
        }

        // Redirection intelligente après login
        $redirectUrl = session()->getTempdata('redirect_after_login');
        if ($redirectUrl)
		{
            return redirect()->to(site_url($redirectUrl))->with('success', 'Connexion réussie. Redirection vers le détail DS.');
        }

        return redirect()->to(site_url('rattrapage'));
    }

    // -------------------------------------------------------------------
    //  PAGE "Mot de passe oublié"
    // -------------------------------------------------------------------
    public function forgotPassword()
    {
        helper('form');

        return view('auth/forgot_password', [
            'error'   => session()->getFlashdata('error'),
            'message' => session()->getFlashdata('message'),
        ]);
    }

    // -------------------------------------------------------------------
    //  TRAITEMENT DU FORMULAIRE "Mot de passe oublié"
    // -------------------------------------------------------------------
    public function doForgotPassword()
    {
        helper('form');

        $login = trim($this->request->getPost('login') ?? '');

        if ($login === '')
		{
            return view('auth/forgot_password', [
                'error' => 'Veuillez saisir votre identifiant universitaire ou votre email.',
            ]);
        }

        $user = $this->authService->getUtilisateur($login);

        if (! $user)
		{
            return view('auth/forgot_password', [
                'message' => 'Si un compte existe pour cet identifiant, un email de réinitialisation a été envoyé.',
            ]);
        }

        $token   = bin2hex(random_bytes(16));
        $expires = Time::now()->addHours(1);

		$this->authService->majTokenReset($user['code'], $token, $expires);

        $emailService = Services::email();
        $resetLink    = site_url('reinitialiser/' . $token);

        $emailService->setTo($user['email']);
        $emailService->setSubject('Réinitialisation de votre mot de passe');
        $emailService->setMessage(
            'Bonjour ' . esc($user['prenom']) . ' ' . esc($user['nom']) . ",<br><br>" .
            'Vous avez demandé la réinitialisation de votre mot de passe.<br>' .
            'Cliquez sur le lien ci-dessous (valable 1 heure) :<br><br>' .
            '<a href="' . $resetLink . '">Réinitialiser mon mot de passe</a><br><br>' .
            "Si vous n\'êtes pas à l\'origine de cette demande, ignorez ce message."
        );

        if (! $emailService->send())
		{
            return view('auth/forgot_password', [
                'error' => 'Erreur lors de l’envoi de l’email de réinitialisation.',
            ]);
        }

        return view('auth/forgot_password', [
            'message' => 'Un email de réinitialisation a été envoyé (si un compte existe pour cet identifiant).',
        ]);
    }

    // -------------------------------------------------------------------
    //  FORMULAIRE DE NOUVEAU MOT DE PASSE
    // -------------------------------------------------------------------
    public function resetPassword(?string $token = null)
    {
        helper('form');

        if ($token === null) {
            return redirect()->to(site_url('connecter'));
        }

		$user = $this->authService->getParTokenReset($token);

        if (! $user) {
            session()->setFlashdata('error', 'Lien de réinitialisation invalide.');
            return redirect()->to(site_url('connecter'));
        }

        if (! empty($user['reset_expires']) && Time::now()->isAfter($user['reset_expires'])) {
            session()->setFlashdata('error', 'Lien de réinitialisation expiré.');
            return redirect()->to(site_url('connecter'));
        }

        return view('auth/reset_password', [
            'token'  => $token,
            'error'  => session()->getFlashdata('error'),
        ]);
    }

    // -------------------------------------------------------------------
    //  TRAITEMENT DU NOUVEAU MOT DE PASSE
    // -------------------------------------------------------------------
    public function doResetPassword(string $token)
    {
        helper('form');

        $rules = [
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            session()->setFlashdata('error', 'Mot de passe invalide ou non identique.');
            return redirect()->to(site_url('reinitialiser/' . $token));
        }

        $user  = $this->authService->getParTokenReset($token);

        if (! $user) {
            session()->setFlashdata('error', 'Lien de réinitialisation invalide.');
            return redirect()->to(site_url('connecter'));
        }

        // Vérifier expiration
        if (! empty($user['reset_expires']) && Time::now()->isAfter($user['reset_expires'])) {
            session()->setFlashdata('error', 'Lien de réinitialisation expiré.');
            return redirect()->to(site_url('connecter'));
        }

        $newPassword = $this->request->getPost('password');

        $this->authService->majMotDePasse($user['code'], $newPassword);

        session()->setFlashdata('message', 'Mot de passe modifié, vous pouvez vous connecter.');
        return redirect()->to(site_url('connecter'));
    }

    /**
     * Déconnexion
     */
    public function logout()
    {
		$user  = $this->authService->getUtilisateur(session()->get('code'));
		$this->authService->majTokenRemember($user['code'], null, null);
        setcookie('remember_token', '', time() - 3600, '/');
        session()->destroy();

        return redirect()->to('/connecter');
    }

}
