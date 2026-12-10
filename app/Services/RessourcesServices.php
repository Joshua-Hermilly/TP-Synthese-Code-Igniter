<?php

namespace App\Services;

use App\Models\RessourceModel;
use App\Models\SemestreModel;
use CodeIgniter\Pager\Pager;


class RessourcesServices extends BaseService
{
	/*----------------------------------*/
	/* ATTRIBUT                         */
	/*----------------------------------*/
	private RessourceModel $ressourceModel;

	/*----------------------------------*/
	/* CONSTRUCTEUR                     */
	/*----------------------------------*/
	public function __construct() 
	{
		$this->ressourceModel = new RessourceModel();
	}
	
	/*----------------------------------*/
	/* GET                              */
	/*----------------------------------*/
	public function getPagines(int $parPage, array $filtres = []): array
	{
		return $this->ressourceModel->getPagines($parPage, $filtres);
	}

	public function getPager(): Pager
	{
		return $this->ressourceModel->pager;
	}

	public function getSemestres(): array
	{
		return model(SemestreModel::class)->getPourSelectParId();
	}

	/*----------------------------------*/
	/* SET                              */
	/*----------------------------------*/
	public function modifier(string $code, array $donnees): bool
	{
		return $this->ressourceModel->modifier($code, $donnees);
	}

	public function supprimer(string $code): bool
	{
		return $this->ressourceModel->supprimer($code);
	}

	public function inserer(array $donnees): ?string
	{
		return $this->ressourceModel->ajouter($donnees) ? null : 'erreur lors de l\'insertion en base';
	}

}