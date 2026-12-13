<?php

namespace App\Controllers;

use App\Services\EnseignantsService;
use App\Services\ProfilService;

class EnseignantController extends BaseController
{
	private EnseignantsService $service;
	private ProfilService $profilService;

	public function __construct()
	{
		helper(['form']);

		$this->service       = service('enseignants');
		$this->profilService = service('profil');
	}

	public function index()
	{
		$perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);
		$filters = ['keyword' => $this->request->getGet('keyword') ?? ''];

		return view('enseignant/index', [
			'enseignants' => $this->service->getPagines($perPage, $filters),
			'pager'       => $this->service->getPager(),
			'filters'     => $filters,
			'success'     => session()->getFlashdata('success'),
		]);
	}

	public function ajout()
	{
		return view('gestion/ajout', [
			'title'       => 'Ajouter un enseignant',
			'pageType'    => 'enseignants',
			'backUrl'     => 'enseignants',
			'action'      => 'enseignants/ajouter',
			'description' => 'L’enseignant recevra un email pour définir son mot de passe.',
			'fields'      => [
				['name' => 'username', 'label' => 'Code enseignant', 'maxlength' => 10],
				['name' => 'nom',      'label' => 'Nom',             'maxlength' => 100],
				['name' => 'prenom',   'label' => 'Prénom',          'maxlength' => 100],
				['name' => 'email',    'label' => 'Email',           'type' => 'email', 'maxlength' => 100],
			],
		]);
	}

	public function ajouter()
	{
		$rules = [
			'username' => 'required|alpha_numeric|min_length[3]|max_length[10]|is_unique[enseignant.code]',
			'nom'      => 'required|min_length[2]|max_length[100]',
			'prenom'   => 'required|min_length[2]|max_length[100]',
			'email'    => 'required|valid_email|max_length[100]|is_unique[enseignant.email]',
		];

		if (! $this->validate($rules))
		{
			return redirect()->back()
			                 ->withInput()
			                 ->with('error', implode(' ', $this->validator->getErrors()));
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
			return redirect()->to(site_url('enseignants'))
			                 ->with('error', 'Enseignant créé, mais l\'email d\'invitation n\'a pas pu être envoyé.');
		}

		return redirect()->to(site_url('enseignants'))
		                 ->with('success', 'Enseignant créé. Un email lui a été envoyé pour définir son mot de passe.');
	}

	public function modifier(string $code)
	{
		$enseignant = $this->service->getEnseignant($code);
		if ($enseignant === null)
		{
			return redirect()->to(site_url('enseignants'))->with('error', 'L\'enseignant n\'existe pas.');
		}

		return view('enseignant/modifier', ['enseignant' => $enseignant]);
	}

	public function mettreAJour(string $code)
	{
		if ($this->service->getEnseignant($code) === null)
		{
			return redirect()->to(site_url('enseignants'))->with('error', 'L\'enseignant n\'existe pas.');
		}

		$rules = [
			'nom'    => 'required|min_length[2]|max_length[100]',
			'prenom' => 'required|min_length[2]|max_length[100]',
			'email'  => 'required|valid_email|max_length[100]',
		];

		if (! $this->validate($rules))
		{
			return redirect()->back()
			                 ->withInput()
			                 ->with('error', implode(' ', $this->validator->getErrors()));
		}

		$email = $this->request->getPost('email');
		if ($this->service->emailUtiliseParUnAutre($email, $code))
		{
			return redirect()->back()->withInput()->with('error', 'Cette adresse email est déjà utilisée.');
		}

		$donnees = [
			'nom'    => $this->request->getPost('nom'),
			'prenom' => $this->request->getPost('prenom'),
			'email'  => $email,
		];

		if (! $this->service->modifier($code, $donnees))
		{
			return redirect()->back()->withInput()->with('error', 'La modification a échoué.');
		}

		return redirect()->to(site_url('enseignants'))->with('success', 'Enseignant modifié.');
	}

	public function confirmerSuppression(string $code)
	{
		$enseignant = $this->service->getEnseignant($code);
		if ($enseignant === null)
		{
			return redirect()->to(site_url('enseignants'))->with('error', 'L\'enseignant n\'existe pas.');
		}

		return view('enseignant/supprimer', [
			'enseignant'  => $enseignant,
			'dependances' => $this->service->getDependances($code),
		]);
	}

	public function supprimer(string $code)
	{
		if (! $this->service->supprimer($code))
		{
			return redirect()->to(site_url('enseignants'))
			                 ->with('error', 'L\'enseignant n\'existe pas ou sa suppression a échoué.');
		}

		return redirect()->to(site_url('enseignants'))->with('success', 'Enseignant supprimé.');
	}
}
