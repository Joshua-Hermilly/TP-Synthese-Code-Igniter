<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Enums\TypeExam;
use App\Services\DsServices;

class DsController extends BaseController
{
	protected Auth       $authController;
	protected DsServices $dsService;

	public function __construct()
	{
		helper(['form']);

		$this->authController = new Auth();
		$this->dsService      = new DsServices();

		session()->set('role', $this->dsService->fonctionEnseignant(session()->get('code') ?? ''));
	}

	/**
	 * Liste des DS avec filtres
	 */
	public function index()
	{
		if ($this->authController->isConnected())
		{
			return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
		}

		$this->dsService->majEtats();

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
			'dsList'  => $this->dsService->getPagines($perPage, $filters),
			'pager'   => $this->dsService->getPager(),
			'filters' => $filters ];

		$data = array_merge($data, $this->dsService->getSelects());

		return view('ds/index', $data);
	}

	/**
	 * Détail d'un DS
	 */
	public function detail($id = null)
	{
		if ($this->authController->isConnected())
		{
			session()->setTempdata('redirect_after_login', 'ds/detail/' . $id, 300);
			return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
		}

		if (! $id)
		{
			return redirect()->to('ds')->with('error', 'ID du DS non spécifié');
		}

		$ds = $this->dsService->getDsAvecDetails((int) $id);
		if (! $ds)
		{
			return $this->dsIntrouvable();
		}

		$perPage   = max((int) ($this->request->getGet('perPage') ?? 10), 1);
		$keyword   = $this->request->getGet('keyword') ?? '';
		$etudiants = $this->dsService->getAbsentsDuDs((int) $id, $perPage, $keyword);

		return view('ds/detail', [
			'students' => $etudiants['students'],
			'pager'    => $etudiants['pager'],
			'keyword'  => $keyword,
			'ds'       => $ds ]);
	}

	/**
	 * Formulaire d'ajout d'un DS
	 */
	public function ajout()
	{
		if ($this->authController->isConnected())
		{
			return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
		}

		if ($this->authController->isDE())
		{
			return redirect()->to('rattrapage')->with('error', 'Vous n\'avez pas la permission d\'accéder à cette page.');
		}

		$perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);
		$keyword = $this->request->getGet('keyword') ?? '';

		$data      = $this->dsService->formulaireAjout($this->request->getGet('semester'));
		$etudiants = $this->dsService->getEtudiantsDuSemestre($data['semester'][0], $perPage, $keyword);

		$data['students'  ] = $etudiants['students'];
		$data['pager'     ] = $etudiants['pager'];
		$data['keyword'   ] = $keyword;
		$data['validation'] = \Config\Services::validation();

		return view('ds/ajout', $data);
	}

	/**
	 * Sauvegarde d'un nouveau DS
	 */
	public function save()
	{
		if ($this->authController->isConnected())
		{
			return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
		}

		if ($this->authController->isDE())
		{
			return redirect()->to('rattrapage')->with('error', 'Vous n\'avez pas la permission d\'accéder à cette page.');
		}

		if (! $this->validate($this->dsService->reglesAjout()))
		{
			return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
		}

		$idDs = $this->dsService->creer($this->request->getPost());
		if (! $idDs)
		{
			return redirect()->back()->withInput()->with('error', 'Erreur lors de la création du DS');
		}

		return redirect()->to('ds/detail/' . $idDs)->with('success', 'DS ajouté avec succès');
	}

	/**
	 * Formulaire de modification d'un DS
	 */
	public function modifier($id)
	{
		if ($this->authController->isConnected())
		{
			return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
		}

		if ($this->authController->isDE())
		{
			return redirect()->to('rattrapage')->with('error', 'Vous n\'avez pas la permission d\'accéder à cette page.');
		}

		$ds = $this->dsService->getDsAvecDetails((int) $id);
		if (! $ds)
		{
			return $this->dsIntrouvable();
		}

		$perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);
		$keyword = $this->request->getGet('keyword') ?? '';

		return view('ds/modifier', $this->donneesModification( $ds, $perPage, $keyword,	\Config\Services::validation() ));
	}

	/**
	 * Mise à jour d'un DS
	 */
	public function update($id)
	{
		if ($this->authController->isConnected())
		{
			return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
		}
		if ($this->authController->isDE())
		{
			return redirect()->to('rattrapage')->with('error', 'Vous n\'avez pas la permission d\'accéder à cette page.');
		}

		$ds = $this->dsService->getDsAvecDetails((int) $id);
		if (! $ds)
		{
			return $this->dsIntrouvable();
		}

		if (! $this->validate($this->dsService->reglesModification()))
		{
			$perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);
			$keyword = $this->request->getGet('keyword') ?? '';

			return view('ds/modifier', $this->donneesModification( $ds, $perPage, $keyword, $this->validator ));
		}

		if (! $this->dsService->modifier($ds, $this->request->getPost()))
		{
			return redirect()->back()->withInput()->with('error', 'Erreur lors de la modification du DS');
		}

		return redirect()->to('ds/detail/' . $ds['id_ds'])->with('success', 'DS modifié avec succès');
	}

	/**
	 * Valider un rattrapage pour un DS
	 */
	public function validerRattrapage($id)
	{
		if ($this->authController->isConnected())
		{
			return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
		}
		if ($this->authController->isENS())
		{
			return redirect()->to('rattrapage')->with('error', 'Vous n\'avez pas la permission d\'accéder à cette page.');
		}

		// TODO: Implémenter la validation de rattrapage
		return redirect()->to('ds/detail/' . $id)->with('success', 'Rattrapage validé');
	}

	/**
	 * Refuser un rattrapage pour un DS
	 */
	public function refuserRattrapage($id)
	{
		if ($this->authController->isConnected())
		{
			return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
		}

		if ($this->authController->isENS())
		{
			return redirect()->to('rattrapage')->with('error', 'Vous n\'avez pas la permission d\'accéder à cette page.');
		}

		if (! $id)
		{
			return redirect()->to('ds')->with('error', 'ID du DS non spécifié');
		}

		if (! $this->dsService->dsExiste((int) $id))
		{
			return $this->dsIntrouvable();
		}

		if (! $this->dsService->refuserRattrapage((int) $id))
		{
			return redirect()->to('ds')->with('error', 'Erreur lors du refus du rattrapage.');
		}

		return redirect()->to('ds')->with('success', 'Rattrapage refusé avec succès. État du DS mis à jour.');
	}

	/*-----------------------------------------------*/
	/*                       AJAX                    */
	/*-----------------------------------------------*/

	public function getResourcesBySemester()
	{
		return $this->response->setJSON($this->dsService->ressourcesPourAjax($this->request->getGet('semester') ?? ''));
	}

	public function getTeachersByResource()
	{
		return $this->response->setJSON($this->dsService->enseignantsParRessource($this->request->getGet('resource') ?? ''));
	}

	public function getStudentsBySemester()
	{
		return $this->response->setJSON($this->dsService->etudiantsPourAjax($this->request->getGet('semester') ?? '', $this->request->getGet('keyword') ?? ''));
	}

	/*---------------------------------------------------*/
	/*                     UTILITAIRES                   */
	/*---------------------------------------------------*/

	private function donneesModification(array $ds, int $perPage, string $keyword, $validation): array
	{
		$etudiants = $this->dsService->getEtudiantsDuSemestreAvecAbsence($ds['semestre_code'], (int) $ds['id_ds'], $perPage, $keyword);

		return [
			'students'   => $etudiants['students'],
			'pager'      => $etudiants['pager'],
			'keyword'    => $keyword,
			'ds'         => $ds,
			'types'      => TypeExam::pourSelect(),
			'validation' => $validation ];
	}

	private function dsIntrouvable()
	{
		return redirect()->to('ds')->with('error', 'DS non trouvé');
	}
}