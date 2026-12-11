<?php

namespace App\Controllers;

use App\Enums\TypeExam;
use App\Services\DsServices;

class DsController extends BaseController
{
	protected DsServices $dsService;

	public function __construct()
	{
		helper(['form']);

		$this->dsService = new DsServices();
		$session         = session();
		$session->set('role', $this->dsService->fonctionEnseignant($session->get('code') ?? ''));
	}

	public function index()
	{
		$this->dsService->majEtats();

		$perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);
		$filters = [
			'keyword'    => $this->request->getGet('keyword'   ) ?? '',
			'resource'   => $this->request->getGet('resource'  ) ?? '',
			'semester'   => $this->request->getGet('semester'  ) ?? '',
			'teacher'    => $this->request->getGet('teacher'   ) ?? '',
			'date_debut' => $this->request->getGet('date_debut') ?? '',
			'date_fin'   => $this->request->getGet('date_fin'  ) ?? '', ];

		$data = [
			'dsList'  => $this->dsService->getPagines($perPage, $filters),
			'pager'   => $this->dsService->getPager(),
			'filters' => $filters ];

		$data = array_merge($data, $this->dsService->getSelects());

		return view('ds/index', $data);
	}

	public function detail($id = null)
	{
		if (! $id)
		{
			return redirect()->to('ds')->with('error', 'ID du DS non spécifié');
		}

		$ds = $this->dsService->getDsAvecDetails((int) $id);
		if (! $ds)
		{
			return redirect()->to('ds')->with('error', 'DS non trouvé');
		}

		$perPage    = max((int) ($this->request->getGet('perPage') ?? 10), 1);
		$keyword    = $this->request->getGet('keyword') ?? '';
		$etudiants  = $this->dsService->getAbsentsDuDs((int) $id, $perPage, $keyword);
		$nbJustifie =  $this->dsService->getAbsentsAvecJustifi($id, $keyword);

		return view('ds/detail', [
			'students'   => $etudiants['students'],
			'pager'      => $etudiants['pager'],
			'keyword'    => $keyword,
			'ds'         => $ds,
			'nbJustifie' => $nbJustifie		
			]);
	}

	public function ajout()
	{

		$perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);
		$keyword = $this->request->getGet('keyword') ?? '';

		$data      = $this->dsService->formulaireAjout($this->request->getGet('semester'), $this->request->getGet('resource'));
		$etudiants = $this->dsService->getEtudiantsDuSemestre($data['semester'][0], $perPage, $keyword);

		$cle = $this->cleSelectionAjout($data['semester'][0]);
		if (! session()->getFlashdata('garderSelection') || ! session()->has($cle))
		{
			session()->set($cle, ['absent' => [], 'justifie' => []]);
		}

		$data['students'  ] = $etudiants['students'];
		$data['pager'     ] = $etudiants['pager'];
		$data['keyword'   ] = $keyword;
		$data['selection' ] = session()->get($cle);
		$data['validation'] = \Config\Services::validation();

		return view('ds/ajout', $data);
	}

	public function actualiserAjout()
	{
		$semestreAffiche = $this->request->getPost('semestre_affiche') ?? '';
		$this->memoriserSelection($this->cleSelectionAjout($semestreAffiche));

		$parametres = [
			'semester' => $this->request->getPost('semester') ?? '',
			'resource' => $this->request->getPost('resource') ?? '',
			'keyword'  => $this->request->getPost('keyword' ) ?? '' ];

		if ($parametres['semester'] === $semestreAffiche && $this->request->getPost('page') !== null)
		{
			$parametres['page'] = (int) $this->request->getPost('page');
		}

		session()->setFlashdata('garderSelection', true);

		return redirect()->to(site_url('ds/ajouter') . '?' . http_build_query($parametres))->withInput();
	}

	public function save()
	{
		if ($this->request->getPost('page') !== null)
		{
			return $this->actualiserAjout();
		}

		$cle       = $this->cleSelectionAjout($this->request->getPost('semestre_affiche') ?? '');
		$selection = $this->memoriserSelection($cle);

		if (! $this->validate($this->dsService->reglesAjout()))
		{
			session()->setFlashdata('garderSelection', true);
			return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
		}

		$idDs = $this->dsService->creer($this->avecSelection($selection));
		if (! $idDs)
		{
			session()->setFlashdata('garderSelection', true);
			return redirect()->back()->withInput()->with('error', 'Erreur lors de la création du DS');
		}

		session()->remove($cle);

		return redirect()->to('ds/detail/' . $idDs)->with('success', 'DS ajouté avec succès');
	}

	public function modifier($id)
	{
		$ds = $this->dsService->getDsAvecDetails((int) $id);
		if (! $ds)
		{
			return redirect()->to('ds')->with('error', 'DS non trouvé');
		}

		$cle = $this->cleSelectionModification((int) $id);
		if (! session()->getFlashdata('garderSelection') || ! session()->has($cle))
		{
			session()->set($cle, $this->dsService->getSelectionInitiale((int) $id));
		}

		$perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);
		$keyword = $this->request->getGet('keyword') ?? '';

		return view('ds/modifier', $this->donneesModification( $ds, $perPage, $keyword,	\Config\Services::validation() ));
	}

	public function update($id)
	{
		$ds = $this->dsService->getDsAvecDetails((int) $id);
		if (! $ds)
		{
			return redirect()->to('ds')->with('error', 'DS non trouvé');
		}

		$cle       = $this->cleSelectionModification((int) $ds['id_ds']);
		$selection = $this->memoriserSelection($cle);

		if ($this->request->getPost('page') !== null)
		{
			$parametres = [
				'page'    => (int) $this->request->getPost('page'),
				'keyword' => $this->request->getPost('keyword') ?? '' ];

			session()->setFlashdata('garderSelection', true);

			return redirect()->to(site_url('ds/modifier/' . $ds['id_ds']) . '?' . http_build_query($parametres))->withInput();
		}

		if (! $this->validate($this->dsService->reglesModification()))
		{
			$perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);
			$keyword = $this->request->getPost('keyword') ?? '';

			return view('ds/modifier', $this->donneesModification( $ds, $perPage, $keyword, $this->validator ));
		}

		if (! $this->dsService->modifier($ds, $this->avecSelection($selection)))
		{
			session()->setFlashdata('garderSelection', true);
			return redirect()->back()->withInput()->with('error', 'Erreur lors de la modification du DS');
		}

		session()->remove($cle);

		return redirect()->to('ds/detail/' . $ds['id_ds'])->with('success', 'DS modifié avec succès');
	}

	public function validerRattrapage($id)
	{
		return redirect()->to('ds/detail/' . $id)->with('success', 'Rattrapage validé');
	}

	public function refuserRattrapage($id)
	{
		if (! $id)
		{
			return redirect()->to('ds')->with('error', 'ID du DS non spécifié');
		}

		if (! $this->dsService->dsExiste((int) $id))
		{
			return redirect()->to('ds')->with('error', 'DS non trouvé');
		}

		if (! $this->dsService->refuserRattrapage((int) $id))
		{
			return redirect()->to('ds')->with('error', 'Erreur lors du refus du rattrapage.');
		}

		return redirect()->to('ds')->with('success', 'Rattrapage refusé avec succès. État du DS mis à jour.');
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
			'selection'  => session()->get($this->cleSelectionModification((int) $ds['id_ds'])),
			'ds'         => $ds,
			'types'      => TypeExam::pourSelect(),
			'validation' => $validation ];
	}

	private function cleSelectionAjout(string $codeSemestre): string
	{
		return 'selection_ds_ajout_' . $codeSemestre;
	}
	private function cleSelectionModification(int $idDs): string
	{
		return 'selection_ds_' . $idDs;
	}

	private function memoriserSelection(string $cle): array
	{
		$selection = session()->get($cle) ?? ['absent' => [], 'justifie' => []];
		$affiches  = (array) ($this->request->getPost('affiche' ) ?? []);
		$absents   = (array) ($this->request->getPost('absent'  ) ?? []);
		$justifies = (array) ($this->request->getPost('justifie') ?? []);

		foreach (array_keys($affiches) as $code)
		{
			unset($selection['absent'][$code], $selection['justifie'][$code]);

			if (isset($absents[$code]  )) $selection['absent'  ][$code] = '1';
			if (isset($justifies[$code])) $selection['justifie'][$code] = '1';
		}

		session()->set($cle, $selection);

		return $selection;
	}

	private function avecSelection(array $selection): array
	{
		$post = $this->request->getPost();
		$post['absent'  ] = $selection['absent'  ];
		$post['justifie'] = $selection['justifie'];

		return $post;
	}
}