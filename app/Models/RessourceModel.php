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
	public function getPagines(int $parPage, array $filtres = []): array
	{
		return $this->select  ('ressource.code_ressource, ressource.nom_ressource, ressource.id_semestre, s.code AS semestre_code')
					->join    ('semestre s', 's.id_semestre = ressource.id_semestre', 'left')
					->appliquerFiltres($filtres)
					->orderBy ('ressource.code_ressource', 'ASC')
					->paginate($parPage, 'default');
	}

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

	/* Ce qui sera supprimé en cascade avec la ressource */
	public function compterDependances(string $codeRessource): array
	{
		return [
			'ds'          => $this->db->table('ds')
									  ->where('code_ressource', $codeRessource)
									  ->countAllResults(),
			'absences'    => $this->db->table('absence a')
									  ->join ('ds', 'ds.id_ds = a.id_ds')
									  ->where('ds.code_ressource', $codeRessource)
									  ->countAllResults(),
			'rattrapages' => $this->db->table('rattrapage r')
									  ->join ('ds', 'ds.id_ds = r.id_ds')
									  ->where('ds.code_ressource', $codeRessource)
									  ->countAllResults(),
			'enseignants' => $this->db->table('enseignantRessource')
									  ->where('code_ressource', $codeRessource)
									  ->countAllResults(),
		];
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
	/* SET                              */
	/*----------------------------------*/
	public function ajouter(array $donnees): bool
	{
		return (bool) $this->insert($donnees, false);
	}

	public function modifier(string $code, array $donnees): bool
	{
		return $this->update($code, $donnees);
	}

	public function supprimer(string $code): bool
	{
		return (bool) $this->delete($code);
	}

	/*----------------------------------*/
	/* UTILITAIRES                      */
	/*----------------------------------*/
	private function appliquerFiltres(array $filtres): static
	{
		if (! empty($filtres['keyword']))
		{
			$this->groupStart()
				   ->like  ('ressource.code_ressource', $filtres['keyword'], 'both', null, true)
				   ->orLike('ressource.nom_ressource' , $filtres['keyword'], 'both', null, true)
				   ->orLike('s.code'                  , $filtres['keyword'], 'both', null, true)
				 ->groupEnd();
		}

		return $this;
	}

	private function joinSemestre(string $codeSemestre): static
	{
		return $this->join ('semestre s', 's.id_semestre = ressource.id_semestre')
					->where('s.code', $codeSemestre);
	}

}