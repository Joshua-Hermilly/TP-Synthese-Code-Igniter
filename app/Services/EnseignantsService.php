<?php

namespace App\Services;

use App\Models\EnseignantModel;
use CodeIgniter\Pager\Pager;

class EnseignantsService
{
	private EnseignantModel $enseignantModel;

	public function __construct()
	{
		$this->enseignantModel = new EnseignantModel();
	}

	public function getPagines(int $parPage, array $filtres = []): array
	{
		return $this->enseignantModel->getPagines($parPage, $filtres);
	}

	public function getPager(): Pager
	{
		return $this->enseignantModel->pager;
	}

	public function getEnseignant(string $code): ?array
	{
		$enseignant = $this->enseignantModel->find($code);

		return $enseignant !== null && $enseignant['fonction'] === 'ENS' ? $enseignant : null;
	}

	public function getDependances(string $code): array
	{
		return $this->enseignantModel->compterDependances($code);
	}

	public function emailUtiliseParUnAutre(string $email, string $code): bool
	{
		return $this->enseignantModel->emailUtiliseParUnAutre($email, $code);
	}

	public function modifier(string $code, array $donnees): bool
	{
		return $this->getEnseignant($code) !== null
			&& $this->enseignantModel->modifier($code, $donnees);
	}

	public function supprimer(string $code): bool
	{
		return $this->getEnseignant($code) !== null
			&& $this->enseignantModel->supprimer($code);
	}
}
