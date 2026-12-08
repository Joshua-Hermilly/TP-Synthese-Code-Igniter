<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TeachersModel;
use CodeIgniter\I18n\Time;
use Config\Services;

class AuthController extends BaseController
{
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
			$hashRememberToken = hash('sha256', $rememberToken);
            $model             = new TeachersModel();
            $user              = $model->where('remember_token', $hashRememberToken)
				                       ->where('remember_expires_at >', gmdate('Y-m-d H:i:s'))->first();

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
	private function updateToken($user,$model)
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
		$model->update($user['code'],
							['remember_token' => hash('sha256', $remember_token),
							'remember_expires_at' => gmdate('Y-m-d H:i:s', $date_expiration),
							]);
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

    public function isDE()
	{
        $session = session();
        $role    = $session->get('fonction');

        if ($role !== 'DE') { return true; }
        return false;
    }

    public function isENS() {
        $session = session();
        $role = $session->get('fonction');
        if ($role !== 'ENS') {
            return true;
        }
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

        if (! $this->validate($rules)) {
            return view('auth/login', [
                'error' => 'Veuillez remplir tous les champs.',
            ]);
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $remember = $this->request->getPost('remember');

        $model = new TeachersModel();

        // Login par code OU par email
        $user = $model
            ->groupStart()
                ->where('code', $username)
                ->orWhere('email', $username)
            ->groupEnd()
            ->first();

        if (! $user || ! password_verify($password, $user['password'])) {
            return view('auth/login', [
                'error' => 'Identifiant ou mot de passe incorrect.',
            ]);
        }

        // OK → session
        $this->startSessionForUser($user);

        // "Se souvenir de moi"
        if ($remember)
		{
			$this->updateToken($user,$model);
        } else {
            // Supprimer le cookie
            setcookie('remember_token', '', time() - 3600, '/');
        }

        // Redirection intelligente après login
        $redirectUrl = session()->getTempdata('redirect_after_login');
        if ($redirectUrl) {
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

        if ($login === '') {
            return view('auth/forgot_password', [
                'error' => 'Veuillez saisir votre identifiant universitaire ou votre email.',
            ]);
        }

        $model = new TeachersModel();

        $user = $model
            ->groupStart()
                ->where('code', $login)
                ->orWhere('email', $login)
            ->groupEnd()
            ->first();

        if (! $user) {
            return view('auth/forgot_password', [
                'message' => 'Si un compte existe pour cet identifiant, un email de réinitialisation a été envoyé.',
            ]);
        }

        $token   = bin2hex(random_bytes(16));
        $expires = Time::now()->addHours(1);

        $model->update($user['code'], [
            'reset_token'   => $token,
            'reset_expires' => $expires->toDateTimeString(),
        ]);

        $emailService = Services::email();

        $resetLink = site_url('reinitialiser/' . $token);

        $emailService->setTo($user['email']);
        $emailService->setSubject('Réinitialisation de votre mot de passe');
        $emailService->setMessage(
            'Bonjour ' . esc($user['prenom']) . ' ' . esc($user['nom']) . ",<br><br>" .
            'Vous avez demandé la réinitialisation de votre mot de passe.<br>' .
            'Cliquez sur le lien ci-dessous (valable 1 heure) :<br><br>' .
            '<a href="' . $resetLink . '">Réinitialiser mon mot de passe</a><br><br>' .
            "Si vous n\'êtes pas à l\'origine de cette demande, ignorez ce message."
        );

        if (! $emailService->send()) {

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

        $model = new TeachersModel();
        $user  = $model->where('reset_token', $token)->first();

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

        $model = new TeachersModel();
        $user  = $model->where('reset_token', $token)->first();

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

        $model->update($user['code'], [
            'password'      => password_hash($newPassword, PASSWORD_DEFAULT),
            'reset_token'   => null,
            'reset_expires' => null,
			'remember_token' => null,
			'remember_expires_at' => null,
        ]);

        session()->setFlashdata('message', 'Mot de passe modifié, vous pouvez vous connecter.');
        return redirect()->to(site_url('connecter'));
    }

    /**
     * Déconnexion
     */
    public function logout()
    {
		$model = new TeachersModel();
		$user  = $model->where('code', session()->get('code'))->first();
		$model->update($user['code'], [
			'remember_token' => null,
			'remember_expires_at' => null,
		]);
        setcookie('remember_token', '', time() - 3600, '/');
        session()->destroy();

        return redirect()->to('/connecter');
    }

}
