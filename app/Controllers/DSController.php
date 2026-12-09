<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Services\DsServices;

class DS extends BaseController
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

        [$perPage] = $this->dsService->pagination($this->request->getGet());
        $filtres   = $this->dsService->filtres($this->request->getGet());

        return view('ds/index', $this->dsService->liste($perPage, $filtres));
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

		$ds = $this->dsService->getDs((int) $id);
		if (! $ds) return $this->dsIntrouvable();

		[$perPage, $keyword] = $this->dsService->pagination($this->request->getGet());

		return view('ds/detail', $this->dsService->detail($ds, $perPage, $keyword));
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

        [$perPage, $keyword] = $this->dsService->pagination($this->request->getGet());

        $data = $this->dsService->formulaireAjout($this->request->getGet('semester'), $perPage, $keyword);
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

		$ds = $this->dsService->getDs((int) $id);
		if (! $ds) return $this->dsIntrouvable();

		[$perPage, $keyword] = $this->dsService->pagination($this->request->getGet());

		$data = $this->dsService->formulaireModification($ds, $perPage, $keyword);
		$data['validation'] = \Config\Services::validation();

		return view('ds/modifier', $data);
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

		$ds = $this->dsService->getDs((int) $id);
		if (! $ds) return $this->dsIntrouvable();

		if (! $this->validate($this->dsService->reglesModification()))
		{
			[$perPage, $keyword] = $this->dsService->pagination($this->request->getGet());

			$data = $this->dsService->formulaireModification($ds, $perPage, $keyword);
			$data['validation'] = $this->validator;

			return view('ds/modifier', $data);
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
		if (! $this->dsService->dsExiste((int) $id)) return $this->dsIntrouvable();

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
		return $this->response->setJSON( $this->dsService->ressourcesPourAjax($this->request->getGet('semester') ?? '') );
	}

	public function getTeachersByResource()
	{
		return $this->response->setJSON( $this->dsService->enseignantsParRessource($this->request->getGet('resource') ?? '') );
	}

	public function getStudentsBySemester()
	{
		return $this->response->setJSON( $this->dsService->etudiantsPourAjax( $this->request->getGet('semester') ?? '', $this->request->getGet('keyword' ) ?? '') );
	}

    /*---------------------------------------------------*/
    /*                     UTILITAIRES                   */
    /*---------------------------------------------------*/

    private function dsIntrouvable()
    {
        return redirect()->to('ds')->with('error', 'DS non trouvé');
    }
}