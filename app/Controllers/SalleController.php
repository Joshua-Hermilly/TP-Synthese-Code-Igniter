<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Services\SalleService;

class SalleController extends BaseController
{
	private SalleService $salleService;

	public function __construct()
	{
		helper(['form']);

		$this->salleService = new SalleService();
	}

	public function index()
	{
		$perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);

		return view('salle/index', [
			'salles' => $this->salleService->getPagines($perPage),
			'pager'  => $this->salleService->getPager(),
		]);
	}

	public function ajout()
	{
		return view('salle/ajout', [
			'types'  => $this->salleService->getTypesSalle(),
			'errors' => session()->getFlashdata('errors') ?? [],
		]);
	}

	public function ajouterSalle()
	{
		if (! $this->validate($this->salleService->regles()))
		{
			return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
		}

		if ($this->salleService->existeDeja($this->request->getPost()))
		{
			return redirect()->back()->withInput()->with('errors', ['numero_salle' => 'Ce numéro de salle existe déjà.']);
		}

		if ($this->salleService->creerSalle($this->request->getPost()) === false)
		{
			return redirect()->back()->withInput()->with('error', 'Erreur lors de l\'ajout de la salle.');
		}

		return redirect()->to('salle')->with('success', 'Salle ajoutée avec succès.');
	}

	public function modifier($id)
	{
		$salle = $this->salleService->getSalle((int) $id);
		if (! $salle)
		{
			return redirect()->to('salle')->with('error', 'Salle non trouvée.');
		}

		return view('salle/modifier', [
			'salle'  => $salle,
			'types'  => $this->salleService->getTypesSalle(),
			'errors' => session()->getFlashdata('errors') ?? [],
		]);
	}

	public function modifierSalle($id)
	{
		$id = (int) $id;
		if (! $this->salleService->getSalle($id))
		{
			return redirect()->to('salle')->with('error', 'Salle non trouvée.');
		}

		if (! $this->validate($this->salleService->regles()))
		{
			return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
		}

		if ($this->salleService->existeDeja($this->request->getPost(), $id))
		{
			return redirect()->back()->withInput()->with('errors', ['numero_salle' => 'Ce numéro de salle existe déjà.']);
		}

		if (! $this->salleService->modifierSalle($id, $this->request->getPost()))
		{
			return redirect()->back()->withInput()->with('error', 'Erreur lors de la modification de la salle.');
		}

		return redirect()->to('salle')->with('success', 'Salle modifiée avec succès.');
	}

	public function supprimerSalle($id)
	{
		$id = (int) $id;
		if (! $this->salleService->getSalle($id))
		{
			return redirect()->to('salle')->with('error', 'Salle non trouvée.');
		}

		if ($this->salleService->estUtilisee($id))
		{
			return redirect()->to('salle')->with('error', 'Cette salle est utilisée par un rattrapage, elle ne peut pas être supprimée.');
		}

		if (! $this->salleService->supprimerSalle($id))
		{
			return redirect()->to('salle')->with('error', 'Erreur lors de la suppression de la salle.');
		}

		return redirect()->to('salle')->with('success', 'Salle supprimée avec succès.');
	}
}
