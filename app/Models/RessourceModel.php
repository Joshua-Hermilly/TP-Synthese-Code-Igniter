<?php

namespace App\Models;

use CodeIgniter\Model;

class RessourceModel extends Model
{
	/*----------------------------------*/
	/* ATTRIBUTS                        */
	/*----------------------------------*/
	protected $table            = 'ressource';
	protected $primaryKey       = 'code_ressource';
	protected $useAutoIncrement = false;
	protected $returnType       = 'array';
	protected $useTimestamps    = false;
	protected $allowedFields    = ['code_ressource', 'id_semestre', 'nom_ressource'];

	/*----------------------------------*/
	/* GET                              */
	/*----------------------------------*/
	public function getParSemestre(string $codeSemestre): array
	{
		return $this->select ('ressource.code_ressource, ressource.nom_ressource, ressource.id_semestre')
					->joinSemestre($codeSemestre)
					->orderBy('ressource.code_ressource', 'ASC')
					->findAll();
	}

	public function getPourSelect(): array
	{
		$ressources = $this->select ('code_ressource, nom_ressource')
						   ->orderBy('code_ressource', 'ASC')
						   ->findAll();

		return array_column($ressources, 'nom_ressource', 'code_ressource');
	}

	public function getParSemestrePourSelect(string $codeSemestre): array
	{
		$ressources = $this->select ("ressource.code_ressource, ressource.code_ressource || ' - ' || ressource.nom_ressource AS libelle", false)
						   ->joinSemestre($codeSemestre)
						   ->orderBy('ressource.code_ressource', 'ASC')
						   ->findAll();

		return array_column($ressources, 'libelle', 'code_ressource');
	}

	public function getParSemestrePourAjax(string $codeSemestre): array
	{
		return $this->select ('ressource.code_ressource AS code, ressource.nom_ressource AS nom')
					->joinSemestre($codeSemestre)
					->orderBy('ressource.code_ressource', 'ASC')
					->findAll();
	}

	public function getCodes(): array
	{
		return array_column($this->select('code_ressource')->findAll(), 'code_ressource');
	}

	public function getNom(string $codeRessource): ?string
	{
		return $this->find($codeRessource)['nom_ressource'] ?? null;
	}

	public function appartientAuSemestre(string $codeRessource, string $codeSemestre): bool
	{
		return $this->joinSemestre($codeSemestre)
					->where('ressource.code_ressource', $codeRessource)
					->countAllResults() > 0;
	}

	/*----------------------------------*/
	/* UTILITAIRES                      */
	/*----------------------------------*/
	private function joinSemestre(string $codeSemestre): static
	{
		return $this->join ('semestre s', 's.id_semestre = ressource.id_semestre')
					->where('s.code', $codeSemestre);
	}

}