<?php

namespace App\Controllers;

use App\Services\ElevesService;

class ElevesController extends BaseController
{
	private ElevesService $service;
	private Auth $authController;

	public function __construct()
	{
		helper(['form']);

		$this->service        = service('eleves');
		$this->authController = new Auth();
	}

	public function index()
	{
		$perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);
		$filters = [
			'keyword'    => $this->request->getGet('keyword'   ) ?? '',
			'resource'   => $this->request->getGet('resource'  ) ?? '',
			'semester'   => $this->request->getGet('semester'  ) ?? '',
			'teacher'    => $this->request->getGet('teacher'   ) ?? '',
			'date_debut' => $this->request->getGet('date_debut') ?? '',
			'date_fin'   => $this->request->getGet('date_fin'  ) ?? '',
		];

		$data = [
			'rattrapagesList' => $this->service->getPagines($perPage, $filters),
			'pager'           => $this->service->getPager(),
			'filters'         => $filters,
		];

		$data = array_merge($data, $this->service->getSelects());

		return view('eleves/index', $data);
	}

	public function ajouter()
	{		
		$regles = [
			'code'     => 'required|min_length[10]|max_length[10]',
			'prenom'   => 'required|min_length[3]|max_length[100]',
			'nom'      => 'required|min_length[3]|max_length[100]',
			'mail'     => 'required|min_length[3]|max_length[200]',
			'semestre' => 'required|min_length[1]|max_length[1]'  ,
		];
		if (! $this->validate($regles))
		{
			return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
		}

		$etudiant = [
			'code'     => $this->request->getPost('code'    ),
			'prenom'   => $this->request->getPost('prenom'  ),
			'nom'      => $this->request->getPost('nom'     ),
			'mail'     => $this->request->getPost('mail'    ),
			'semestre' => $this->request->getPost('semestre'),
		];
		$resultat = $this->service->inserer($etudiant);
		if ($resultat['erreur'] !== null)
		{
			return redirect()->back()->withInput()->with('error', $resultat['erreur']);
		}
		
		return $this->index();
	}

	public function modifier($code)
	{
		if ($this->service->getEtudiant($code) == null)
		{
			return redirect()->back()->withInput()->with('error', 'L\'etudiant n\existe pas.');
		}
		
		$regles = [
			'prenom'   => 'required|min_length[3]|max_length[100]',
			'nom'      => 'required|min_length[3]|max_length[100]',
			'mail'     => 'required|min_length[3]|max_length[200]',
			'semestre' => 'required|min_length[1]|max_length[1]'  ,
		];
		if (! $this->validate($regles))
		{
			return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
		}

		$etudiant = [
			'code'     => $code,
			'prenom'   => $this->request->getPost('prenom'  ),
			'nom'      => $this->request->getPost('nom'     ),
			'mail'     => $this->request->getPost('mail'    ),
			'semestre' => $this->request->getPost('semestre'),
		];
		if (! $this->service->modifier($etudiant))
		{
			return redirect()->back()->withInput()->with('error', 'La modification n\'est réussi.');
		}

		return view('eleves/modifier', ['resultat' => session()->getFlashdata('resultat')]);
	}

	public function supprimer($code)
	{
		if ($this->service->getEtudiant($code) == null)
		{
			return redirect()->back()->withInput()->with('error', 'L\'etudiant n\existe pas.');
		}
		if (! $this->service->supprimer($code))
		{
			return redirect()->back()->withInput()->with('error', 'La suppression n\'est réussi.');
		}
		return view('eleves/index', ['resultat' => session()->getFlashdata('resultat')]);
	}

	public function importer()
	{
		$regles = [
			'fichier' => 'uploaded[fichier]|ext_in[fichier,csv]|max_size[fichier,2048]',
		];
		if (! $this->validate($regles))
		{
			return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
		}

		$fichier  = $this->request->getFile('fichier');
		$resultat = $this->service->importerCSV($fichier->getTempName());
		if ($resultat['erreur'] !== null)
		{
			return redirect()->back()->withInput()->with('error', $resultat['erreur']);
		}

		return redirect()->to(site_url('eleves'))->with('resultat', $resultat);
	}
}
