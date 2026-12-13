<?php

namespace App\Controllers;

use App\Services\ProfilService;

class ProfilController extends BaseController
{
	private ProfilService $profilService;

	public function __construct()
	{
		helper(['form']);

		$this->profilService  = new ProfilService();
	}

	public function afficher()
	{
		return view('profil/profil', $this->donneesProfil());
	}

	public function modifier()
	{
		return view('profil/modification', $this->donneesProfil());
	}

	public function mettreAJour()
	{
		$session = session();
		$code    = $session->get('code');
		$photo   = $this->request->getFile('photo');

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

		$session->set([
			'nom'    => $infos['nom'   ],
			'prenom' => $infos['prenom'],
			'email'  => $infos['email' ],
		]);

		if ($cheminPhoto !== null) $session->set('photo', $cheminPhoto);

		return redirect()->to(site_url('profil'))
		                 ->with('message', 'Votre profil a été mis à jour avec succès.');
	}

	public function modifierMotDePasse()
	{
		return view('profil/modifier_mdp');
	}

	public function sauvegarderMotDePasse()
	{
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

	public function creerEnseignant()
	{
		return view('profil/creer_enseignant');
	}

	public function sauvegarderEnseignant()
	{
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

		$jeton = $this->profilService->creerEnseignant($infos);

		if ($jeton === null)
		{
			return redirect()->back()
			                 ->withInput()
			                 ->with('error', 'Erreur lors de la création de l\'enseignant.');
		}

		if (! $this->profilService->envoyerInvitation($infos, $jeton))
		{
			return redirect()->to(site_url('profil'))
			                 ->with('error', 'Enseignant créé, mais l\'email n\'a pas pu être envoyé.');
		}

		return redirect()->to(site_url('profil'))
		                 ->with('message', 'Enseignant créé. Un email lui a été envoyé pour définir son mot de passe.');
	}

	public function gererRessources()
	{
		$semestres = $this->profilService->getSemestres();
		$semestre  = (string) ($this->request->getGet('semester') ?? '');
		if (! \array_key_exists($semestre, $semestres))
		{
			$semestre = (string) (array_key_first($semestres) ?? '');
		}

		return view('profil/gestion_ressources', [
			'enseignantRessource' => $this->profilService->getCodesRessources(session()->get('code')),
			'semestres'           => $semestres,
			'semestre'            => $semestre,
			'ressources'          => $semestre === '' ? [] : $this->profilService->getRessourcesDuSemestre($semestre),
		]);
	}

	public function mettreAJourRessources()
	{
		$semestre   = (string) ($this->request->getPost('semester') ?? '');
		$semestres  = $this->profilService->getSemestres();
		$ressources = $this->request->getPost('resources') ?? [];

		if (! \array_key_exists($semestre, $semestres) || ! \is_array($ressources))
		{
			return redirect()->to(site_url('profil/gestion-ressources'))
			                 ->with('error', 'Les ressources transmises sont invalides.');
		}
		foreach ($ressources as $ressource)
		{
			if (! \is_string($ressource))
			{
				return redirect()->to(site_url('profil/gestion-ressources'))
				                 ->with('error', 'Les ressources transmises sont invalides.');
			}
		}

		$destination = site_url('profil/gestion-ressources') . '?' . http_build_query(['semester' => $semestre]);
		if (! $this->profilService->remplacerRessourcesDuSemestre(session()->get('code'), $semestre, $ressources))
		{
			return redirect()->to($destination)
			                 ->withInput()
			                 ->with('error', 'Erreur lors de la mise à jour des ressources.');
		}

		return redirect()->to($destination)
		                 ->with('message', 'Ressources mises à jour avec succès.');
	}

	/*----------------------------------*/
	/* UTILITAIRES                      */
	/*----------------------------------*/
	private function donneesProfil(): array
	{
		$session = session();
		return [
			'user'       => $this->profilService->getEnseignant($session->get('code')),
			'validation' => $session->getFlashdata('validation'),
			'error'      => $session->getFlashdata('error'),
			'message'    => $session->getFlashdata('message'),
		];
	}
}