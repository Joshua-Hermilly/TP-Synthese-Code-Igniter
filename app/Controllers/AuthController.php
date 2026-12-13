<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class AuthController extends BaseController
{
    private function startSessionForUser(array $user): void
    {
        session()->set([
            'connected' => true,
            'code'      => $user['code'],
            'nom'       => $user['nom'],
            'prenom'    => $user['prenom'],
            'email'     => $user['email'],
            'fonction'  => $user['fonction'],
        ]);
    }

    public function index()
    {
        helper(['form', 'cookie']);

        $session = session();

        if ($session->get('connected'))
		{
            $redirectUrl = $session->getTempdata('redirect_after_login');
            if ($redirectUrl)
			{
                return redirect()->to(site_url($redirectUrl));
            }
            return redirect()->to(site_url('rattrapage'));
        }

		$rememberToken = get_cookie('remember_token');

		if ($rememberToken)
		{
            $user = service('authentification')->getParTokenConnexion($rememberToken);

            if ($user)
			{
                $this->startSessionForUser($user);
                $redirectUrl = $session->getTempdata('redirect_after_login');
                if ($redirectUrl)
				{
                    return redirect()->to(site_url($redirectUrl));
                }
                return redirect()->to(site_url('rattrapage'));
            }
        }

        return view('auth/login', [
            'error'   => $session->getFlashdata('error'),
            'message' => $session->getFlashdata('message'),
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

		service('authentification')->majTokenRemember($user['code'], $remember_token, $date_expiration);
	}

    public function login()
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

        $user = service('authentification')->getUtilisateur($username);

        if (! $user || ! password_verify($password, $user['motdepasse']))
		{
            return view('auth/login', ['error' => 'Identifiant ou mot de passe incorrect.',]);
        }

        $this->startSessionForUser($user);

        if ($remember)
		{
			$this->updateToken($user);
        } else
		{
            setcookie('remember_token', '', time() - 3600, '/');
        }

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
		$session= session();

        return view('auth/forgot_password', [
            'error'   => $session->getFlashdata('error'),
            'message' => $session->getFlashdata('message'),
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

        $user = service('authentification')->getUtilisateur($login);

        if (! $user)
		{
            return view('auth/forgot_password', [
                'message' => 'Si un compte existe pour cet identifiant, un email de réinitialisation a été envoyé.',
            ]);
        }

        $token   = bin2hex(random_bytes(16));
        $expires = Time::now()->addHours(1);

		service('authentification')->majTokenReset($user['code'], $token, $expires);

        $resetLink = site_url('reinitialiser/' . $token);

        if (! service('notifier')->notifierReinitialisationMdp($user, $resetLink))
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

		$user = service('authentification')->getParTokenReset($token);
		$session= session();

        if (! $user) {
            $session->setFlashdata('error', 'Lien de réinitialisation invalide.');
            return redirect()->to(site_url('connecter'));
        }

        if (! empty($user['reset_expires']) && Time::now()->isAfter($user['reset_expires'])) {
            $session->setFlashdata('error', 'Lien de réinitialisation expiré.');
            return redirect()->to(site_url('connecter'));
        }

        return view('auth/reset_password', [
            'token'  => $token,
            'error'  => $session->getFlashdata('error'),
        ]);
    }

    // -------------------------------------------------------------------
    //  TRAITEMENT DU NOUVEAU MOT DE PASSE
    // -------------------------------------------------------------------
    public function doResetPassword(string $token)
    {
        helper('form');
		$session= session();

        $rules = [
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules))
		{
            $session->setFlashdata('error', 'Mot de passe invalide ou non identique.');
            return redirect()->to(site_url('reinitialiser/' . $token));
        }

        $user  = service('authentification')->getParTokenReset($token);

        if (!$user)
		{
			return redirect()->to('connecter')->with('error', 'Lien de réinitialisation invalide.');
        }

        if (!empty($user['reset_expires']) && Time::now()->isAfter($user['reset_expires']))
		{
			return redirect()->to('connecter')->with('error', 'Lien de réinitialisation expiré.');
        }

        $newPassword = $this->request->getPost('password');

        service('authentification')->majMotDePasse($user['code'], $newPassword);

        $session->setFlashdata('message', 'Mot de passe modifié, vous pouvez vous connecter.');
        return redirect()->to(site_url('connecter'));
    }

    /**
     * Déconnexion
     */
    public function logout()
    {
		$session = session();
		$user    = service('authentification')->getUtilisateur($session->get('code'));

		service('authentification')->majTokenRemember($user['code'], null, null);
        setcookie('remember_token', '', time() - 3600, '/');
        $session->destroy();

        return redirect()->to('/connecter');
    }

}
