<?php

namespace App\Controllers;

use App\Enums\TypeExam;
use App\Models\EnseignantModel;
use App\Services\RattrapageService;

class RattrapageController extends BaseController
{
	protected RattrapageService $service;

	public function __construct()
	{
		helper(['form']);
		$session = session();

		$this->service = new RattrapageService();

		$enseignantModel = new EnseignantModel();
		$session->set('role', $enseignantModel->getFonction($session->get('code') ?? ''));
	}

	public function index()
	{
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
		$idDs = (int) $idDs;
		$ds   = $this->service->getDsAvecDetails($idDs);
		if (! $ds)
		{
			return redirect()->to('ds')->with('error', 'DS non trouvé');
		}
		if (! $this->service->estEnseignentDs(session()->get('code'), $idDs))
		{
			return redirect()->to('ds')->with('error', 'Le DS n\'appartient pas à l\'enseignant.');
		}

		$cle = $this->cleSelectionAjout($idDs);
		if (! session()->getFlashdata('garderSelection') || ! session()->has($cle))
		{
			session()->set($cle, []);
		}

		$keyword = $this->request->getGet('keyword') ?? '';

		return view('rattrapage/ajout', $this->donneesAjout($ds, $keyword));
	}

	public function save($idDs)
	{
		$idDs = (int) $idDs;
		$ds   = $this->service->getDsAvecDetails($idDs);
		if (! $ds) 
		{
			return redirect()->to('rattrapage')->with('error', 'DS non trouvé');
		}
		if (! $this->service->estEnseignentDs(session()->get('code'), $idDs))
		{
			return redirect()->to('rattrapage')->with('error', 'Le DS n\'appartient pas à l\'enseignant.');
		}

		$justifications = $this->request->getPost('justify' ) ?? [];
		$affiches       = $this->request->getPost('affiches') ?? [];
		if (! \is_array($justifications) || ! \is_array($affiches))
		{
			return redirect()->back()->withInput()->with('error', 'Les convocations transmises sont invalides.');
		}

		$cle       = $this->cleSelectionAjout($idDs);
		$selection = $this->memoriserSelection($cle, 'justify');

		if ($this->request->getPost('rechercher') !== null)
		{
			session()->setFlashdata('garderSelection', true);

			return redirect()->to(site_url('rattrapage/ajouter/' . $idDs) . '?' . http_build_query(['keyword' => $this->request->getPost('keyword') ?? '']))->withInput();
		}

		if ($this->request->getPost('actualiser_salle') !== null)
		{
			$this->alerterTypeSalle();
			session()->setFlashdata('garderSelection', true);

			return redirect()->to(site_url('rattrapage/ajouter/' . $idDs) . '?' . http_build_query(['keyword' => $this->request->getPost('keyword') ?? '']))->withInput();
		}

		$rules = [
			'date'      => 'required|valid_date',
			'hour'      => 'required|regex_match[/^(?:[01]\d|2[0-3]):[0-5]\d$/]',
			'type'      => 'required|in_list[' . TypeExam::pourInList() . ']',
			'duration'  => 'required|regex_match[/^(?=.*[1-9])(?:[01]\d|2[0-3]):[0-5]\d$/]',
			'room'      => 'required|alpha_numeric|max_length[10]',
			'justify.*' => 'in_list[on,off]',
		];

		if (! $this->validate($rules)) 
		{
			$keyword = $this->request->getPost('keyword') ?? '';

			return view('rattrapage/ajout', $this->donneesAjout($ds, $keyword, $this->validator));
		}

		if ($this->salleDejaPrise())
		{
			session()->setFlashdata('garderSelection', true);
			return redirect()->back()->withInput()->with('error', 'Cette salle est déjà réservée pour un autre rattrapage sur ce créneau.');
		}

		$enConflit = $this->elevesDejaConvoques(array_keys($selection), null);
		if ($enConflit !== [])
		{
			session()->setFlashdata('garderSelection', true);
			return redirect()->back()->withInput()->with('error', 'Déjà convoqué(s) à un autre rattrapage sur ce créneau : ' . implode(', ', $enConflit) . '.');
		}

		$messageType = $this->service->verifierTypeSalle((string) $this->request->getPost('room'), (string) $this->request->getPost('type'));
		if ($messageType !== null)
		{
			session()->setFlashdata('garderSelection', true);
			return redirect()->back()->withInput()->with('error', $messageType);
		}

		$idRattrapage = $this->service->creer($ds, $this->request->getPost(), array_fill_keys(array_keys($selection), 'on'));
		if ($idRattrapage === false) 
		{
			session()->setFlashdata('garderSelection', true);
			return redirect()->back()->withInput()->with('error', 'Erreur lors de la création du rattrapage');
		}

		session()->remove($cle);

		return redirect()->to('rattrapage')->with('success', 'Rattrapage ajouté avec succès');
	}

	public function confirmerAnnulation($id)
	{
		$rattrapage = $this->service->getRattrapageAvecDetails((int) $id);
		if (! $rattrapage)
		{
			return redirect()->to('rattrapage')->with('error', 'Rattrapage non trouvé');
		}

		return view('rattrapage/annuler', ['rattrapage' => $rattrapage]);
	}

	public function refuser($id)
	{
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
		$rattrapage = $this->service->getRattrapageAvecDetails((int) $id);
		if (! $rattrapage) 
		{
			return redirect()->to('rattrapage')->with('error', 'Rattrapage non trouvé');
		}
		if (! $this->service->estEnseignentRattrapage(session()->get('code'), $id))
		{
			return redirect()->to('rattrapage')->with('error', 'Le DS n\'appartient pas à l\'enseignant.');
		}

		$cle = $this->cleSelectionModification((int) $id);
		if (! session()->getFlashdata('garderSelection') || ! session()->has($cle))
		{
			session()->set($cle, $this->service->getSelectionInitiale((int) $id, (int) $rattrapage['id_ds']));
		}

		$keyword = $this->request->getGet('keyword') ?? '';

		return view('rattrapage/modifier', $this->donneesModification(
			$rattrapage,
			$keyword,
			\Config\Services::validation()
		));
	}

	public function update($id)
	{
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
			'duration' => 'required|regex_match[/^(?=.*[1-9])(?:[01]\d|2[0-3]):[0-5]\d$/]',
			'room'     => 'required|alpha_numeric|max_length[10]',
		];

		$convocations = $this->request->getPost('rattrape') ?? [];
		$affiches     = $this->request->getPost('affiches') ?? [];
		if (! \is_array($convocations) || ! \is_array($affiches))
		{
			return redirect()->back()->withInput()->with('error', 'Les convocations transmises sont invalides.');
		}

		$cle       = $this->cleSelectionModification($id);
		$selection = $this->memoriserSelection($cle, 'rattrape');

		if ($this->request->getPost('rechercher') !== null)
		{
			session()->setFlashdata('garderSelection', true);

			return redirect()->to(site_url('rattrapage/modifier/' . $id) . '?' . http_build_query(['keyword' => $this->request->getPost('keyword') ?? '']))->withInput();
		}

		if ($this->request->getPost('actualiser_salle') !== null)
		{
			$this->alerterTypeSalle();
			session()->setFlashdata('garderSelection', true);

			return redirect()->to(site_url('rattrapage/modifier/' . $id) . '?' . http_build_query(['keyword' => $this->request->getPost('keyword') ?? '']))->withInput();
		}

		if (! $this->validate($rules))
		{
			$keyword = $this->request->getPost('keyword') ?? '';

			return view('rattrapage/modifier', $this->donneesModification(
				$rattrapage,
				$keyword,
				$this->validator
			));
		}

		if ($this->salleDejaPrise($id))
		{
			session()->setFlashdata('garderSelection', true);
			return redirect()->back()->withInput()->with('error', 'Cette salle est déjà réservée pour un autre rattrapage sur ce créneau.');
		}

		$enConflit = $this->elevesDejaConvoques(array_keys($selection), $id);
		if ($enConflit !== [])
		{
			session()->setFlashdata('garderSelection', true);
			return redirect()->back()->withInput()->with('error', 'Déjà convoqué(s) à un autre rattrapage sur ce créneau : ' . implode(', ', $enConflit) . '.');
		}

		$messageType = $this->service->verifierTypeSalle((string) $this->request->getPost('room'), (string) $this->request->getPost('type'));
		if ($messageType !== null)
		{
			session()->setFlashdata('garderSelection', true);
			return redirect()->back()->withInput()->with('error', $messageType);
		}

		$tousLesAbsents = array_column($this->service->getAbsentsAvecConvocation((int) $rattrapage['id_ds'], ''), 'id');
		if (! $this->service->modifier($id, $rattrapage, $this->request->getPost(), $tousLesAbsents, array_keys($selection)))
		{
			session()->setFlashdata('garderSelection', true);
			return redirect()->back()->withInput()->with('error', 'Erreur lors de la modification du rattrapage');
		}

		session()->remove($cle);

		return redirect()->to('rattrapage/detail/' . $id)->with('success', 'Rattrapage modifié avec succès');
	}

	private function donneesAjout(array $ds, string $keyword, $validation = null): array
	{
		$data = [
			'DSInformation' => [
				'idDs'           => $ds['id_ds'],
				'semester'       => $ds['semestre_code'],
				'resource'       => $ds['code_ressource'] . ' ' . $ds['nom_ressource'],
				'teacher'        => $ds['enseignant_complet'],
				'date'           => $ds['date_ds'],
				'type'           => $ds['type_exam'],
				'duration'       => $ds['duree_minutes'],
			],
			'students' => $this->service->getAbsentsAvecConvocation((int) $ds['id_ds'], $keyword),
			'keyword'   => $keyword,
			'selection' => session()->get($this->cleSelectionAjout((int) $ds['id_ds'])),
			'types'     => TypeExam::pourSelect(),
		] + $this->donneesSalle($ds['type_exam']);

		if ($validation !== null) 
		{
			$data['validation'] = $validation;
		}

		return $data;
	}

	private function donneesModification(array $rattrapage, string $keyword, $validation): array
	{
		return [
			'students'   => $this->service->getAbsentsAvecConvocation((int) $rattrapage['id_ds'], $keyword),
			'keyword'    => $keyword,
			'selection'  => session()->get($this->cleSelectionModification((int) $rattrapage['id_rattrapage'])),
			'rattrapage' => $rattrapage,
			'types'      => TypeExam::pourSelect(),
			'validation' => $validation,
		] + $this->donneesSalle($rattrapage['type_exam'], $rattrapage['salle']);
	}

	private function donneesSalle(string $typeParDefaut, string $salleParDefaut = ''): array
	{
		$type   = (string) ($this->request->getPost('type') ?? old('type') ?? $typeParDefaut);
		$salle  = (string) ($this->request->getPost('room') ?? old('room') ?? $salleParDefaut);
		$salles = $this->service->getSallePourSelect($type);

		return [
			'salles'       => $salles,
			'salleChoisie' => isset($salles[$salle]) ? $salle : '',
		];
	}

	private function alerterTypeSalle(): void
	{
		$salle = (string) ($this->request->getPost('room') ?? '');
		if ($salle === '') return;

		$message = $this->service->verifierTypeSalle($salle, (string) ($this->request->getPost('type') ?? ''));
		if ($message !== null)
		{
			session()->setFlashdata('error', $message);
		}
	}

	private function cleSelectionAjout(int $idDs): string
	{
		return 'selection_rattrapage_ajout_' . $idDs;
	}

	private function cleSelectionModification(int $idRattrapage): string
	{
		return 'selection_rattrapage_' . $idRattrapage;
	}

	private function memoriserSelection(string $cle, string $champ): array
	{
		$selection = session()->get($cle) ?? [];
		$affiches  = (array) ($this->request->getPost('affiches') ?? []);
		$coches    = (array) ($this->request->getPost($champ   ) ?? []);

		foreach ($affiches as $code)
		{
			unset($selection[$code]);

			if (isset($coches[$code]))
			{
				$selection[$code] = '1';
			}
		}

		session()->set($cle, $selection);

		return $selection;
	}

	private function elevesDejaConvoques(array $codesEtudiants, ?int $idRattrapageExclu = null): array
	{
		return $this->service->getElevesDejaConvoques(
			(string) $this->request->getPost('date'),
			(string) $this->request->getPost('hour'),
			(string) $this->request->getPost('duration'),
			$codesEtudiants,
			$idRattrapageExclu
		);
	}

	private function salleDejaPrise(?int $idRattrapageExclu = null): bool
	{
		return $this->service->aDejaRattrapage(
			(string) $this->request->getPost('date'),
			(string) $this->request->getPost('hour'),
			(string) $this->request->getPost('duration'),
			(string) $this->request->getPost('room'),
			$idRattrapageExclu
		);
	}
}