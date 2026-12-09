<?php

namespace App\Controllers;

use App\Enums\TypeExam;
use App\Models\EnseignantModel;
use App\Services\RattrapageService;

class RattrapageController extends BaseController
{
	protected RattrapageService $service;
	protected Auth $authController;

	public function __construct()
	{
		helper(['form']);

		$this->service = new RattrapageService();
		$this->authController = new Auth();

		$enseignantModel = new EnseignantModel();
		session()->set('role', $enseignantModel->getFonction(session()->get('code') ?? ''));
	}

	public function index()
	{
		if (! session()->get('connected')) 
		{
			return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
		}

		$this->service->majEtats();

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

		return view('rattrapage/index', $data);
	}

	public function ajout($idDs)
	{
		if ($this->authController->isConnected()) 
		{
			return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
		}
		if ($this->authController->isENS()) 
		{
			return redirect()->to('rattrapage')->with('error', 'Vous n\'avez pas la permission d\'accéder à cette page.');
		}

		$idDs = (int) $idDs;
		$ds   = $this->service->getDsAvecDetails($idDs);
		if (! $ds) 
		{
			return redirect()->to('ds')->with('error', 'DS non trouvé');
		}
		if (! $this->service->estEnseignentRattrapage(session()->get('code'), $idDs))
		{
			return redirect()->to('ds')->with('error', 'Le DS n\'appartient pas à l\'enseignant.');
		}

		$perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);
		$keyword = $this->request->getGet('keyword') ?? '';

		return view('rattrapage/ajout', $this->donneesAjout($ds, $perPage, $keyword));
	}

	public function save($idDs)
	{
		if ($this->authController->isConnected()) 
		{
			return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
		}
		if ($this->authController->isENS()) 
		{
			return redirect()->to('rattrapage')->with('error', 'Vous n\'avez pas la permission d\'accéder à cette page.');
		}

		$idDs = (int) $idDs;
		$ds   = $this->service->getDsAvecDetails($idDs);
		if (! $ds) 
		{
			return redirect()->to('rattrapage')->with('error', 'DS non trouvé');
		}
		if (! $this->service->estEnseignentRattrapage(session()->get('code'), $idDs))
		{
			return redirect()->to('rattrapage')->with('error', 'Le DS n\'appartient pas à l\'enseignant.');
		}

		$justifications = $this->request->getPost('justify') ?? [];
		if (! \is_array($justifications)) 
		{
			return redirect()->back()->withInput()->with('error', 'Les convocations transmises sont invalides.');
		}

		$rules = [
			'date'      => 'required|valid_date',
			'hour'      => 'required|regex_match[/^(?:[01]\d|2[0-3]):[0-5]\d$/]',
			'type'      => 'required|in_list[' . TypeExam::pourInList() . ']',
			'duration'  => 'required|regex_match[/^(?:[01]\d|2[0-3]):[0-5]\d$/]',
			'room'      => 'required|alpha_numeric|exact_length[3]',
			'justify.*' => 'in_list[on,off]',
		];

		$date     = $this->request->getPost("date"    );
		$hour     = $this->request->getPost("hour"    );
		$duration = $this->request->getPost("duration");
		$salle    = $this->request->getPost("room"    );
		if( $this->service->aDejaRattrapage($date, $hour, $duration, $salle) )
		{
			return redirect()->back()->withInput()->with('error', 'Une rattrapage existe déjà à ce moment, la salle, un éleve ou enseignant est disponible.');
		}

		if (! $this->validate($rules)) 
		{
			$perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);
			$keyword = $this->request->getGet('keyword') ?? '';

			return view('rattrapage/ajout', $this->donneesAjout(
				$ds,
				$perPage,
				$keyword,
				$this->validator,
				$justifications
			));
		}

		$idRattrapage = $this->service->creer($ds, $this->request->getPost(), $justifications);
		if ($idRattrapage === false) 
		{
			return redirect()->back()->withInput()->with('error', 'Erreur lors de la création du rattrapage');
		}

		return redirect()->to('rattrapage')->with('success', 'Rattrapage ajouté avec succès');
	}

	public function confirmerAnnulation($id)
	{
		if ($this->authController->isConnected())
		{
			return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
		}
		if ($this->authController->isENS())
		{
			return redirect()->to('rattrapage')->with('error', 'Vous n\'avez pas la permission d\'accéder à cette page.');
		}

		$rattrapage = $this->service->getRattrapageAvecDetails((int) $id);
		if (! $rattrapage)
		{
			return redirect()->to('rattrapage')->with('error', 'Rattrapage non trouvé');
		}

		return view('rattrapage/annuler', ['rattrapage' => $rattrapage]);
	}

	public function refuser($id)
	{
		if ($this->authController->isConnected()) 
		{
			return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
		}
		if ($this->authController->isENS()) 
		{
			return redirect()->to('rattrapage')->with('error', 'Vous n\'avez pas la permission d\'accéder à cette page.');
		}

		$rattrapage = $this->service->getRattrapageAvecDetails((int) $id);
		if (! $rattrapage) 
		{
			return redirect()->to('ds')->with('error', 'Rattrapage non trouvé');
		}

		$this->service->refuser($rattrapage);

		return redirect()->to('rattrapage')->with('success', 'Rattrapage annulé avec succès.');
	}

	public function detail($id)
	{
		if ($this->authController->isConnected()) 
		{
			return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
		}

		$rattrapage = $this->service->getRattrapageAvecDetails((int) $id);
		if (! $rattrapage) 
		{
			return redirect()->to('rattrapage')->with('error', 'Rattrapage non trouvé');
		}

		$perPage   = max((int) ($this->request->getGet('perPage') ?? 10), 1);
		$keyword   = $this->request->getGet('keyword') ?? '';
		$etudiants = $this->service->getConvoquesDuDs((int) $rattrapage['id_ds'], $perPage, $keyword);

		return view('rattrapage/detail', [
			'students'   => $etudiants['students'],
			'pager'      => $etudiants['pager'],
			'keyword'    => $keyword,
			'rattrapage' => $rattrapage,
		]);
	}

	public function modifier($id)
	{
		if ($this->authController->isConnected()) 
		{
			return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
		}
		if ($this->authController->isENS()) 
		{
			return redirect()->to('rattrapage')->with('error', 'Vous n\'avez pas la permission d\'accéder à cette page.');
		}

		$rattrapage = $this->service->getRattrapageAvecDetails((int) $id);
		if (! $rattrapage) 
		{
			return redirect()->to('rattrapage')->with('error', 'Rattrapage non trouvé');
		}
		if (! $this->service->estEnseignentRattrapage(session()->get('code'), $id))
		{
			return redirect()->to('rattrapage')->with('error', 'Le DS n\'appartient pas à l\'enseignant.');
		}

		$perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);
		$keyword = $this->request->getGet('keyword') ?? '';

		return view('rattrapage/modifier', $this->donneesModification(
			$rattrapage,
			$perPage,
			$keyword,
			\Config\Services::validation()
		));
	}

	public function update($id)
	{
		if ($this->authController->isConnected()) 
		{
			return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
		}
		if ($this->authController->isENS()) 
		{
			return redirect()->to('rattrapage')->with('error', 'Vous n\'avez pas la permission d\'accéder à cette page.');
		}

		$id         = (int) $id;
		$rattrapage = $this->service->getRattrapageAvecDetails($id);
		if (! $rattrapage) 
		{
			return redirect()->to('rattrapage')->with('error', 'Rattrapage non trouvé');
		}
		if (! $this->service->estEnseignentRattrapage(session()->get('code'), $id))
		{
			return redirect()->to('ds')->with('error', 'Le DS n\'appartient pas à l\'enseignant.');
		}

		$rules = [
			'date'     => 'required|valid_date',
			'hour'     => 'required|regex_match[/^(?:[01]\d|2[0-3]):[0-5]\d$/]',
			'type'     => 'required|in_list[' . TypeExam::pourInList() . ']',
			'duration' => 'required|regex_match[/^(?:[01]\d|2[0-3]):[0-5]\d$/]',
			'room'     => 'required|alpha_numeric|exact_length[3]',
		];

		$convocations = $this->request->getPost('rattrape') ?? [];
		if (! \is_array($convocations)) 
		{
			return redirect()->back()->withInput()->with('error', 'Les convocations transmises sont invalides.');
		}

		if (! $this->validate($rules)) 
		{
			$perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);
			$keyword = $this->request->getGet('keyword') ?? '';

			return view('rattrapage/modifier', $this->donneesModification(
				$rattrapage,
				$perPage,
				$keyword,
				$this->validator
			));
		}

		if (! $this->service->modifier($id, $rattrapage, $this->request->getPost(), array_keys($convocations))) 
		{
			return redirect()->back()->withInput()->with('error', 'Erreur lors de la modification du rattrapage');
		}

		return redirect()->to('rattrapage/detail/' . $id)->with('success', 'Rattrapage modifié avec succès');
	}

	private function donneesAjout(array $ds, int $perPage, string $keyword,$validation = null, array $justifications = [] ): array 
	{
		$etudiants = $this->service->getAbsentsAvecConvocation((int) $ds['id_ds'], $perPage, $keyword);
		$data = [
			'DSInformation' => [
				'idDs'           => $ds['id_ds'],
				'codeEnseignant' => $ds['enseignant_code'],
				'semester'       => $ds['semestre_code'],
				'resource'       => $ds['code_ressource'] . ' ' . $ds['nom_ressource'],
				'teacher'        => $ds['enseignant_complet'],
				'date'           => $ds['date_ds'],
				'type'           => $ds['type_exam'],
				'duration'       => $ds['duree_minutes'],
			],
			'students' => $etudiants['students'],
			'pager'    => $etudiants['pager'],
			'keyword'  => $keyword,
			'types'    => TypeExam::pourSelect(),
		];

		if ($validation !== null) 
		{
			$data['validation' ] = $validation;
			$data['old_justify'] = $justifications;
		}

		return $data;
	}

	private function donneesModification(array $rattrapage, int $perPage, string $keyword, $validation): array 
	{
		$etudiants = $this->service->getAbsentsAvecConvocation((int) $rattrapage['id_ds'], $perPage, $keyword);

		return [
			'students'   => $etudiants['students'],
			'pager'      => $etudiants['pager'],
			'keyword'    => $keyword,
			'rattrapage' => $rattrapage,
			'types'      => TypeExam::pourSelect(),
			'validation' => $validation,
		];
	}
}
