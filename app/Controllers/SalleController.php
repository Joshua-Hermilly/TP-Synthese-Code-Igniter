<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Services\SalleService;
use CodeIgniter\HTTP\ResponseInterface;

class SalleController extends BaseController
{
	private SalleService $salleService;

	public function __construct()
	{
		helper(['form']);

		$this->salleService  = new SalleService();
	}

    public function index()
    {

		return view('salle/index', ['salles' => $this->salleService->getSalles()]);
    }

	public function ajout()
	{
		return view('salle/ajout', [
			'errors' => session()->getFlashdata('errors') ?? [],
		]);
	}

	public function save()
	{
		if (! $this->validate($this->salleService->reglesAjout()))
		{
			return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
		}

		if ($this->salleService->creerSalle($this->request->getPost()) === false)
		{
			return redirect()->back()->withInput()->with('error', 'Erreur lors de l\'ajout de la salle.');
		}

		return redirect()->to('salle')->with('success', 'Salle ajoutée avec succès.');
	}
}
