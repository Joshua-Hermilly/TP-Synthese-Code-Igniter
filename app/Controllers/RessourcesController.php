<?php

namespace App\Controllers;

use App\Services\RessourcesServices;

class RessourcesController extends BaseController
{
	/*----------------------------------*/
	/* ATTRIBUT                         */
	/*----------------------------------*/
	private RessourcesServices $service;

	/*----------------------------------*/
	/* CONSTRUCTEUR                     */
	/*----------------------------------*/
	public function __construct()
	{
		helper(['form']);

		$this->service = service('ressources');
	}

	/*----------------------------------*/
	/* LISTE                            */
	/*----------------------------------*/
	public function index()
	{
		$perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);
		$filters = ['keyword' => $this->request->getGet('keyword') ?? ''];

		$data = [
			'ressources' => $this->service->getPagines($perPage, $filters),
			'pager'      => $this->service->getPager(),
			'filters'    => $filters,
			'succes'     => session()->getFlashdata('success'),
		];

		return view('ressources/index', $data);
	}

	public function ajout()
	{
		return view('gestion/ajout', [
			'title'    => 'Ajouter une ressource',
			'pageType' => 'ressources',
			'backUrl'  => 'ressources',
			'action'   => 'ressources/ajouter',
			'fields'   => [
				['name' => 'code',    'label' => 'Code',               'maxlength' => 10, 'placeholder' => 'Ex. R1.01'],
				['name' => 'nom',     'label' => 'Nom de la ressource', 'maxlength' => 100],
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
			return redirect()->back()->withInput()->with('error', 'Une ressource avec ce code existe déjà.');
		}
		if ($raison !== null)
		{
			return redirect()->back()->withInput()->with('error', $raison);
		}

		return redirect()->to(site_url('ressources'))->with('success', 'Ressource ajoutée.');
	}

	/*----------------------------------*/
	/* MODIFICATION                     */
	/*----------------------------------*/
	public function modifier(string $code)
	{
		$ressource = $this->service->getRessource($code);
		if ($ressource === null)
		{
			return redirect()->to(site_url('ressources'))->with('error', 'La ressource n\'existe pas.');
		}

		return view('ressources/modifier', [
			'ressource' => $ressource,
			'semestres' => $this->service->getSemestres(),
		]);
	}

	public function mettreAJour(string $code)
	{
		if ($this->service->getRessource($code) === null)
		{
			return redirect()->to(site_url('ressources'))->with('error', 'La ressource n\'existe pas.');
		}

		if (! $this->validate($this->regles(false)))
		{
			return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
		}

		if (! $this->service->modifier($code, $this->donneesFormulaire($code)))
		{
			return redirect()->back()->withInput()->with('error', 'La modification a échoué.');
		}

		return redirect()->to(site_url('ressources'))->with('success', 'Ressource modifiée.');
	}

	/*----------------------------------*/
	/* SUPPRESSION                      */
	/*----------------------------------*/
	public function confirmerSuppression(string $code)
	{
		$ressource = $this->service->getRessource($code);
		if ($ressource === null)
		{
			return redirect()->to(site_url('ressources'))->with('error', 'La ressource n\'existe pas.');
		}

		return view('ressources/supprimer', [
			'ressource'   => $ressource,
			'dependances' => $this->service->getDependances($code),
		]);
	}

	public function supprimer(string $code)
	{
		if ($this->service->getRessource($code) === null)
		{
			return redirect()->to(site_url('ressources'))->with('error', 'La ressource n\'existe pas.');
		}

		if (! $this->service->supprimer($code))
		{
			return redirect()->to(site_url('ressources'))->with('error', 'La suppression a échoué.');
		}

		return redirect()->to(site_url('ressources'))->with('success', 'Ressource supprimée.');
	}

	/*----------------------------------*/
	/* UTILITAIRES                      */
	/*----------------------------------*/
	private function regles(bool $avecCode): array
	{
		$regles = [
			'nom'      => 'required|max_length[100]',
			'semestre' => 'required|is_not_unique[semestre.id_semestre]',
		];

		if ($avecCode)
		{
			$regles['code'] = 'required|alpha_numeric_punct|max_length[10]';
		}

		return $regles;
	}

	private function donneesFormulaire(string $code): array
	{
		return [
			'code_ressource' => $code,
			'nom_ressource'  => $this->request->getPost('nom'),
			'id_semestre'    => (int) $this->request->getPost('semestre'),
		];
	}
}
