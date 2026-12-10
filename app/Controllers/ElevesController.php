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
		return view('eleves/index', $data);
	}

	public function ajouter()
	{
		return view('eleves/index', ['resultat' => session()->getFlashdata('resultat')]);
	}

	public function modifier($code)
	{
		return view('eleves/modifier', ['resultat' => session()->getFlashdata('resultat')]);
	}

	public function supprimer($code)
	{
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
