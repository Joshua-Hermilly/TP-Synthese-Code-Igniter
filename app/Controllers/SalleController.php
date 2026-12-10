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
}
