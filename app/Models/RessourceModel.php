<?php

namespace App\Models;

use CodeIgniter\Model;

class RessourceModel extends Model
{
	/*----------------------------------*/
	/* ATTRIBUTS                        */
	/*----------------------------------*/
	protected $table            = 'ressource';
	protected $primaryKey       = 'coderessource';
	protected $useAutoIncrement = false;
	protected $returnType       = 'array';
	protected $useTimestamps    = false;
	protected $allowedFields    = ['coderessource', 'id_semestre', 'nomressource'];

	/*----------------------------------*/
	/* GET                              */
	/*----------------------------------*/
	public function getParSemestre(string $codeSemestre): array
	{
		return $this->select ('ressource.coderessource, ressource.nomressource, ressource.id_semestre')
					->joinSemestre($codeSemestre)
					->orderBy('ressource.coderessource', 'ASC')
					->findAll();
	}

	public function getPourSelect(): array
	{
		$ressources = $this->select ('coderessource, nomressource')
						   ->orderBy('coderessource', 'ASC')
						   ->findAll();

		return array_column($ressources, 'nomressource', 'coderessource');
	}

	public function getParSemestrePourSelect(string $codeSemestre): array
	{
		$ressources = $this->select ("ressource.coderessource, ressource.coderessource || ' - ' || ressource.nomressource AS libelle", false)
						   ->joinSemestre($codeSemestre)
						   ->orderBy('ressource.coderessource', 'ASC')
						   ->findAll();

		return array_column($ressources, 'libelle', 'coderessource');
	}

	public function getParSemestrePourAjax(string $codeSemestre): array
	{
		return $this->select ('ressource.coderessource AS code, ressource.nomressource AS nom')
					->joinSemestre($codeSemestre)
					->orderBy('ressource.coderessource', 'ASC')
					->findAll();
	}

	public function getCodes(): array
	{
		return array_column($this->select('coderessource')->findAll(), 'coderessource');
	}

	public function getNom(string $codeRessource): ?string
	{
		return $this->find($codeRessource)['nomressource'] ?? null;
	}

	public function appartientAuSemestre(string $codeRessource, string $codeSemestre): bool
	{
		return $this->joinSemestre($codeSemestre)
					->where('ressource.coderessource', $codeRessource)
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