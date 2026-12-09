<?php

namespace App\Controllers;

use App\Services\ProfilService;

class ProfilController extends BaseController
{
	/*----------------------------------*/
	/* ATTRIBUTS                        */
	/*----------------------------------*/
	private Auth          $authController;
	private ProfilService $profilService;

	public function __construct()
	{
		helper(['form']);

		$this->authController = new Auth();
		$this->profilService  = new ProfilService();
	}

	/*----------------------------------*/
	/* PROFIL                           */
	/*----------------------------------*/
	public function afficher()
	{
		if ($this->authController->isConnected()) return $this->versConnexion();

		return view('profil/profil', $this->donneesProfil());
	}

	public function modifier()
	{
		if ($this->authController->isConnected()) return $this->versConnexion();

		return view('profil/modification', $this->donneesProfil());
	}

	public function mettreAJour()
	{
		if ($this->authController->isConnected()) return $this->versConnexion();

		$code  = session()->get('code');
		$photo = $this->request->getFile('photo');

		$rules = [
			'nom'    => 'required|max_length[100]',
			'prenom' => 'required|max_length[100]',
			'email'  => "required|valid_email|max_length[255]|is_unique[enseignant.email,code,{$code}]",
		];

		if ($this->profilService->photoValide($photo))
		{
			$rules['photo'] = 'uploaded[photo]'
			                . '|max_size[photo,2048]'
			                . '|is_image[photo]'
			                . '|mime_in[photo,image/jpg,image/jpeg,image/png,image/webp]';
		}

		if (! $this->validate($rules))
		{
			return redirect()->to(site_url('profil/modifier'))
			                 ->with('validation', $this->validator)
			                 ->withInput();
		}

		$infos = [
			'nom'    => $this->request->getPost('nom'),
			'prenom' => $this->request->getPost('prenom'),
			'email'  => $this->request->getPost('email'),
		];

		$cheminPhoto = $this->profilService->modifierInfos($code, $infos, $photo);

		session()->set([
			'nom'    => $infos['nom'   ],
			'prenom' => $infos['prenom'],
			'email'  => $infos['email' ],
		]);

		if ($cheminPhoto !== null) session()->set('photo', $cheminPhoto);

		return redirect()->to(site_url('profil'))
		                 ->with('message', 'Votre profil a été mis à jour avec succès.');
	}

	/*----------------------------------*/
	/* MOT DE PASSE                     */
	/*----------------------------------*/
	public function modifierMotDePasse()
	{
		if ($this->authController->isConnected()) return $this->versConnexion();

		return view('profil/modifier_mdp');
	}

	public function sauvegarderMotDePasse()
	{
		if ($this->authController->isConnected()) return $this->versConnexion();

		$rules = [
			'current_password' => 'required',
			'new_password'     => 'required|min_length[8]',
			'confirm_password' => 'required|matches[new_password]',
		];

		$messages = [
			'new_password'     => [ 'min_length' => 'Le mot de passe doit faire au moins 8 caractères.' ],
			'confirm_password' => [ 'matches'    => 'La confirmation ne correspond pas au nouveau mot de passe.' ],
		];

		if (! $this->validate($rules, $messages))
		{
			return redirect()->back()
			                 ->withInput()
			                 ->with('errors', $this->validator->getErrors());
		}

		$modifie = $this->profilService->changerMotDePasse(
			session()->get('code'),
			$this->request->getPost('current_password'),
			$this->request->getPost('new_password')
		);

		if (! $modifie)
		{
			return redirect()->back()
			                 ->withInput()
			                 ->with('error', 'Le mot de passe actuel est incorrect.');
		}

		return redirect()->to(site_url('profil'))
		                 ->with('message', 'Votre mot de passe a été modifié avec succès.');
	}

	/*----------------------------------*/
	/* ENSEIGNANTS ( DE )               */
	/*----------------------------------*/
	public function creerEnseignant()
	{
		if ($this->authController->isConnected() || $this->authController->isDE()) return redirect()->to(site_url('profil'));

		return view('profil/creer_enseignant');
	}

	public function sauvegarderEnseignant()
	{
		if ($this->authController->isConnected() || $this->authController->isDE()) return redirect()->to(site_url('profil'));

		$rules = [
			'username' => 'required|min_length[3]|max_length[10]|is_unique[enseignant.code]',
			'nom'      => 'required|min_length[2]|max_length[100]',
			'prenom'   => 'required|min_length[2]|max_length[100]',
			'email'    => 'required|valid_email|max_length[255]|is_unique[enseignant.email]',
		];

		if (! $this->validate($rules))
		{
			return view('profil/creer_enseignant', [ 'validation' => $this->validator ]);
		}

		$infos = [
			'username' => $this->request->getPost('username'),
			'nom'      => $this->request->getPost('nom'),
			'prenom'   => $this->request->getPost('prenom'),
			'email'    => $this->request->getPost('email'),
		];

		// 1. On crée d'abord le compte ...
		$jeton = $this->profilService->creerEnseignant($infos);

		if ($jeton === null)
		{
			return redirect()->back()
			                 ->withInput()
			                 ->with('error', 'Erreur lors de la création de l\'enseignant.');
		}

		// 2. ... puis on lui envoie le lien pour définir son mot de passe
		if (! $this->profilService->envoyerInvitation($infos, $jeton))
		{
			return redirect()->to(site_url('profil'))
			                 ->with('error', 'Enseignant créé, mais l\'email n\'a pas pu être envoyé.');
		}

		return redirect()->to(site_url('profil'))
		                 ->with('message', 'Enseignant créé. Un email lui a été envoyé pour définir son mot de passe.');
	}

	/*----------------------------------*/
	/* RESSOURCES                       */
	/*----------------------------------*/
	public function gererRessources()
	{
		if ($this->authController->isConnected()) return $this->versConnexion();

		return view('profil/gestion_ressources', [
			'enseignantRessource' => $this->profilService->getCodesRessources(session()->get('code')),
		]);
	}

	public function mettreAJourRessources()
	{
		if ($this->authController->isConnected()) return $this->versConnexion();

		$ressources = $this->request->getPost('resources') ?? [];

		if (! $this->profilService->remplacerRessources(session()->get('code'), $ressources))
		{
			return redirect()->to(site_url('profil/gestion-ressources'))
			                 ->with('error', 'Erreur lors de la mise à jour des ressources.');
		}

		return redirect()->to(site_url('profil/gestion-ressources'))
		                 ->with('message', 'Ressources mises à jour avec succès.');
	}

	public function getRessourcesParSemestre()
	{
		if ($this->authController->isConnected()) return $this->response->setStatusCode(401)->setJSON([]);

		$semestre = $this->request->getGet('semester') ?? '';

		return $this->response->setJSON($this->profilService->getRessourcesDuSemestre($semestre));
	}

	/*----------------------------------*/
	/* UTILITAIRES                      */
	/*----------------------------------*/
	private function versConnexion()
	{
		return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
	}

	private function donneesProfil(): array
	{
		return [
			'user'       => $this->profilService->getEnseignant(session()->get('code')),
			'validation' => session()->getFlashdata('validation'),
			'error'      => session()->getFlashdata('error'),
			'message'    => session()->getFlashdata('message'),
		];
	}
}