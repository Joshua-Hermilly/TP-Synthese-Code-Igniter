<?php

namespace App\Controllers;

use App\Services\ElevesService;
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
	/* GET                              */
	/*----------------------------------*/
	public function index()
	{
		$perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);
		$filters = ['keyword' => $this->request->getGet('keyword') ?? ''];

		$data = [
			'ressources' => $this->service->getPagines($perPage, $filters),
			'pager'     => $this->service->getPager(),
			'filters'   => $filters,
			'resultat'  => session()->getFlashdata('resultat'),
			'succes'    => session()->getFlashdata('success'),
			'semestres' => $this->service->getSemestres(),
		];

		return view('eleves/index', array_merge($data, $this->service->getSelects()));
	}

	/*----------------------------------*/
	/* POST                             */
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
	/* PATCH                            */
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
		if ($this->service->getRessource($code) === null)
		{
			return redirect()->to(site_url('ressource'))->with('error', 'La ressource n\'existe pas.');
		}

		if (! $this->validate($this->regles(false)))
		{
			return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
		}

		if (! $this->service->modifier($code, $this->donneesFormulaire($code)))
		{
			return redirect()->back()->withInput()->with('error', 'La modification a échoué.');
		}

		return redirect()->to(site_url('ressource'))->with('success', 'Ressource modifié.');
	}

	/*----------------------------------*/
	/* DELETE                            */
	/*----------------------------------*/	
	public function supprimer(string $code)
	{
		if ($this->service->getEtudiant($code) === null)
		{
			return redirect()->to(site_url('ressources'))->with('error', 'La ressource n\'existe pas.');
		}

		if (! $this->service->supprimer($code))
		{
			return redirect()->to(site_url('ressources'))->with('error', 'La suppression a échoué.');
		}

		return redirect()->to(site_url('ressources'))->with('success', 'Ressource supprimé.');
	}

	/*----------------------------------*/
	/* UTILITAIRES                      */
	/*----------------------------------*/
	private function regles(bool $avecCode): array
	{
		$regles = [
			'id_semestre'    => 'required|is_not_unique[semestre.id_semestre]',
			'nom_ressource'  => 'required|min_length[10]|max_length[100]',
		];

		if ($avecCode)
		{
			$regles['code_ressource'] = 'required|min_length[10]|max_length[10]';
		}

		return $regles;
	}

	private function donneesFormulaire(string $code): array
	{
		return [
			'code_ressource' => $code,
			'id_semestre'    => $this->request->getPost('id_semestre'  ),
			'nom_ressource'  => $this->request->getPost('nom_ressource'),
		];
	}
}