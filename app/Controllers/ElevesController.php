<?php

namespace App\Controllers;

use App\Services\ElevesService;

class ElevesController extends BaseController
{
	/*----------------------------------*/
	/* ATTRIBUT                         */
	/*----------------------------------*/
	private ElevesService $service;

	/*----------------------------------*/
	/* CONSTRUCTEUR                     */
	/*----------------------------------*/
	public function __construct()
	{
		helper(['form']);

		$this->service = service('eleves');
	}

	/*----------------------------------*/
	/* LISTE                            */
	/*----------------------------------*/
	public function index()
	{
		$perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);
		$filters = ['keyword' => $this->request->getGet('keyword') ?? ''];

		$data = [
			'etudiants' => $this->service->getPagines($perPage, $filters),
			'pager'     => $this->service->getPager(),
			'filters'   => $filters,
			'resultat'  => session()->getFlashdata('resultat'),
			'succes'    => session()->getFlashdata('success'),
		];

		return view('eleves/index', $data);
	}

	public function ajout()
	{
		return view('gestion/ajout', [
			'title'    => 'Ajouter un élève',
			'pageType' => 'eleves',
			'backUrl'  => 'eleves',
			'action'   => 'eleves/ajouter',
			'fields'   => [
				['name' => 'code',    'label' => 'Identifiant', 'maxlength' => 10],
				['name' => 'nom',     'label' => 'Nom',         'maxlength' => 100],
				['name' => 'prenom',  'label' => 'Prénom',      'maxlength' => 100],
				['name' => 'email',   'label' => 'Email',       'type' => 'email', 'maxlength' => 100],
				[
					'name'    => 'semestre',
					'label'   => 'Semestre',
					'type'    => 'select',
					'options' => ['' => 'Choisir un semestre'] + $this->service->getSemestres(),
				],
			],
		]);
	}

	/*----------------------------------*/
	/* AJOUT                            */
	/*----------------------------------*/
	public function ajouter()
	{
		if (! $this->validate($this->regles(true)))
		{
			return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
		}

		$raison = $this->service->inserer($this->donneesFormulaire($this->request->getPost('code')));
		if ($raison === 'doublon')
		{
			return redirect()->back()->withInput()->with('error', 'Un élève avec cet identifiant existe déjà.');
		}
		if ($raison !== null)
		{
			return redirect()->back()->withInput()->with('error', $raison);
		}

		return redirect()->to(site_url('eleves'))->with('success', 'Élève ajouté.');
	}

	/*----------------------------------*/
	/* MODIFICATION                     */
	/*----------------------------------*/
	public function modifier(string $code)
	{
		$etudiant = $this->service->getEtudiant($code);
		if ($etudiant === null)
		{
			return redirect()->to(site_url('eleves'))->with('error', 'L\'élève n\'existe pas.');
		}

		return view('eleves/modifier', [
			'etudiant'  => $etudiant,
			'semestres' => $this->service->getSemestres(),
		]);
	}

	public function mettreAJour(string $code)
	{
		if ($this->service->getEtudiant($code) === null)
		{
			return redirect()->to(site_url('eleves'))->with('error', 'L\'élève n\'existe pas.');
		}

		if (! $this->validate($this->regles(false)))
		{
			return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
		}

		if (! $this->service->modifier($code, $this->donneesFormulaire($code)))
		{
			return redirect()->back()->withInput()->with('error', 'La modification a échoué.');
		}

		return redirect()->to(site_url('eleves'))->with('success', 'Élève modifié.');
	}

	/*----------------------------------*/
	/* SUPPRESSION                      */
	/*----------------------------------*/
	public function confirmerSuppression(string $code)
	{
		$etudiant = $this->service->getEtudiant($code);
		if ($etudiant === null)
		{
			return redirect()->to(site_url('eleves'))->with('error', 'L\'élève n\'existe pas.');
		}

		return view('eleves/supprimer', [
			'etudiant'    => $etudiant,
			'dependances' => $this->service->getDependances($code),
		]);
	}

	public function supprimer(string $code)
	{
		if ($this->service->getEtudiant($code) === null)
		{
			return redirect()->to(site_url('eleves'))->with('error', 'L\'élève n\'existe pas.');
		}

		if (! $this->service->supprimer($code))
		{
			return redirect()->to(site_url('eleves'))->with('error', 'La suppression a échoué.');
		}

		return redirect()->to(site_url('eleves'))->with('success', 'Élève supprimé.');
	}

	/*----------------------------------*/
	/* IMPORT                           */
	/*----------------------------------*/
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

	/*----------------------------------*/
	/* UTILITAIRES                      */
	/*----------------------------------*/
	private function regles(bool $avecCode): array
	{
		$regles = [
			'prenom'   => 'required|max_length[100]',
			'nom'      => 'required|max_length[100]',
			'email'    => 'required|valid_email|max_length[100]',
			'semestre' => 'required|is_not_unique[semestre.id_semestre]',
		];

		if ($avecCode)
		{
			$regles['code'] = 'required|alpha_numeric|max_length[10]';
		}

		return $regles;
	}

	private function donneesFormulaire(string $code): array
	{
		return [
			'code_etudiant' => $code,
			'prenom'        => $this->request->getPost('prenom'),
			'nom'           => $this->request->getPost('nom'),
			'email'         => $this->request->getPost('email'),
			'id_semestre'   => (int) $this->request->getPost('semestre'),
		];
	}
}
