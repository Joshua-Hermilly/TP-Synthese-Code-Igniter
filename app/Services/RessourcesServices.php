<?php

namespace App\Services;

use App\Models\RessourceModel;
use App\Models\SemestreModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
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
		parent::__construct();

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

	public function getRessource(string $code): ?array
	{
		return $this->ressourceModel->find($code);
	}

	public function getDependances(string $code): array
	{
		return $this->ressourceModel->compterDependances($code);
	}

	/*----------------------------------*/
	/* SET                              */
	/*----------------------------------*/
	public function inserer(array $donnees): ?string
	{
		try
		{
			return $this->ressourceModel->ajouter($donnees) ? null : 'Erreur lors de l\'insertion en base.';
		}
		catch (DatabaseException $exception)
		{
			if (str_contains($exception->getMessage(), 'duplicate key'))
			{
				return 'doublon';
			}

			return 'Erreur lors de l\'insertion en base.';
		}
	}

	public function modifier(string $code, array $donnees): bool
	{
		return $this->ressourceModel->modifier($code, $donnees);
	}

	/* Les DS, absences, rattrapages et liens enseignants sont supprimés par les ON DELETE CASCADE de la base */
	public function supprimer(string $code): bool
	{
		return $this->ressourceModel->supprimer($code);
	}
}
