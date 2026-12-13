<?php

namespace App\Models;

use CodeIgniter\Model;

class EtudiantModel extends Model
{
	/*----------------------------------*/
	/* ATTRIBUTS                        */
	/*----------------------------------*/
	protected $table            = 'etudiant';
	protected $primaryKey       = 'code_etudiant';
	protected $useAutoIncrement = false;
	protected $returnType       = 'array';
	protected $useTimestamps    = false;
	protected $allowedFields    = ['code_etudiant', 'nom', 'prenom', 'email', 'classe', 'id_semestre'];
	protected array $casts      = ['absent' => 'boolean', 'justifie' => '?boolean'];

	/*----------------------------------*/
	/* GET                              */
	/*----------------------------------*/
	public function getPagines(int $parPage, array $filtres = []): array
	{
		return $this->avecIdentite()
					->appliquerFiltres($filtres)
					->ordreAlphabetique()
					->paginate($parPage, 'default');
	}

	public function getAbsentsAvecConvocation(int $idDs, ?string $motCle = null): array
	{
		return $this->avecIdentite()
					->select('a.absence_justifiee AS justifie, a.id_rattrapage')
					->joinAbsence($idDs)
					->appliquerFiltres(['keyword' => $motCle])
					->ordreAlphabetique()
					->findAll();
	}

	public function getAbsentsAvecJustifi(int $idDs, ?string $motCle = null): array
	{
		return $this->absentsDuDsQuery($idDs, $motCle)
					->where('a.absence_justifiee', true)
					->select('a.absence_justifiee AS justifie, a.id_rattrapage')
					->findAll();
	}


	public function getAbsentsDuDs(int $idDs, int $parPage, ?string $motCle = null): array
	{
		return $this->absentsDuDsQuery($idDs, $motCle)
					->select('a.absence_justifiee AS justifie')
					->paginate($parPage, 'default');
	}

	public function getTousAbsentsDuDs(int $idDs): array
	{
		return $this->avecIdentite()
					->select('a.absence_justifiee AS justifie, a.id_rattrapage')
					->joinAbsence($idDs)
					->ordreAlphabetique()
					->findAll();
	}

	public function getConvoquesDuDs(int $idDs, int $parPage, ?string $motCle = null): array
	{
		return $this->avecIdentite()
					->select('a.absence_justifiee AS justifie')
					->joinAbsence($idDs)
					->where('a.id_rattrapage IS NOT NULL')
					->appliquerFiltres(['keyword' => $motCle])
					->ordreAlphabetique()
					->paginate($parPage, 'default');
	}

	public function getConvoquesDuRattrapage(int $idRattrapage): array
	{
		return $this->avecIdentite()
					->select('a.absence_justifiee AS justifie')
					->join('absence a', 'a.code_etudiant = etudiant.code_etudiant')
					->where('a.id_rattrapage', $idRattrapage)
					->ordreAlphabetique()
					->findAll();
	}

	public function getEtudiantsDuSemestreAvecAbsence(string $codeSemestre, ?int $idDs = null): array
	{
		$this->avecIdentite()->joinSemestre($codeSemestre)->ordreAlphabetique();

		if ($idDs !== null)
		{
			$this->avecAbsence($idDs);
		}

		return $this->findAll();
	}

	public function getEtudiantsDuSemestrePagines(string $codeSemestre, int $parPage, ?string $motCle = null): array
	{
		return $this->avecIdentite()
					->joinSemestre($codeSemestre)
					->appliquerFiltres(['keyword' => $motCle])
					->ordreAlphabetique()
					->paginate($parPage, 'default');
	}

	public function getEtudiantsAvecAbsence(int $idDs, int $parPage, ?string $motCle = null): array
	{
		return $this->avecIdentite()
					->avecAbsence($idDs)
					->appliquerFiltres(['keyword' => $motCle])
					->orderBy('absent', 'DESC')
					->ordreAlphabetique()
					->paginate($parPage, 'default');
	}

	public function getEtudiantsDuSemestreAvecAbsencePagines(string $codeSemestre, int $idDs, int $parPage, ?string $motCle = null): array
	{
		return $this->avecIdentite()
					->avecAbsence($idDs)
					->joinSemestre($codeSemestre)
					->appliquerFiltres(['keyword' => $motCle])
					->orderBy('absent', 'DESC')
					->ordreAlphabetique()
					->paginate($parPage, 'default');
	}

	public function getCodesDuSemestre(string $codeSemestre): array
	{
		return array_column(
			$this->select('etudiant.code_etudiant')->joinSemestre($codeSemestre)->findAll(),
			'code_etudiant'
		);
	}

	public function getNomComplet(string $code): ?string
	{
		$etudiant = $this->select("nom || ' ' || prenom AS nom_complet", false)->find($code);

		return $etudiant['nom_complet'] ?? null;
	}

	public function getNomsComplets(array $codes): array
	{
		if (empty($codes)) return [];

		$etudiants = $this->select("nom || ' ' || prenom AS nom_complet", false)
						  ->whereIn('code_etudiant', $codes)
						  ->orderBy('nom'   , 'ASC')
						  ->orderBy('prenom', 'ASC')
						  ->findAll();

		return array_column($etudiants, 'nom_complet');
	}

	public function getEmails(): array
	{
		return array_column($this->select('email')->findAll(), 'email');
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

	public function compterDependances(string $code): array
	{
		return [
			'absences'     => $this->db->table('absence')
								   ->where('code_etudiant', $code)
								   ->countAllResults(),
			'convocations' => $this->db->table('absence')
								   ->where('code_etudiant', $code)
								   ->where('id_rattrapage IS NOT NULL')
								   ->countAllResults(),
		];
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
				   ->like  ('etudiant.nom'   , $filtres['keyword'], 'both', null, true)
				   ->orLike('etudiant.prenom', $filtres['keyword'], 'both', null, true)
				   ->orLike('sem.code'       , $filtres['keyword'], 'both', null, true)
				 ->groupEnd();
		}

		return $this;
	}

	private function avecIdentite(): static
	{
		return $this->select('etudiant.code_etudiant AS id, etudiant.nom, etudiant.prenom, etudiant.email, sem.code AS semestre')
					->join  ('semestre sem', 'sem.id_semestre = etudiant.id_semestre', 'left');
	}

	private function absentsDuDsQuery(int $idDs, ?string $motCle): static
	{
		return $this->avecIdentite()
					->joinAbsence($idDs)
					->appliquerFiltres(['keyword' => $motCle])
					->ordreAlphabetique();
	}

	private function avecAbsence(int $idDs): static
	{
		return $this->select('(a.code_etudiant IS NOT NULL) AS absent, a.absence_justifiee AS justifie', false)
					->joinAbsence($idDs, 'left');
	}

	private function joinAbsence(int $idDs, string $type = 'inner'): static
	{
		return $this->join('absence a', 'a.code_etudiant = etudiant.code_etudiant AND a.id_ds = ' . $idDs, $type);
	}

	private function joinSemestre(string $codeSemestre): static
	{
		return $this->join ('semestre s', 's.id_semestre = etudiant.id_semestre')
					->where('s.code', $codeSemestre);
	}

	private function ordreAlphabetique(): static
	{
		return $this->orderBy('etudiant.nom'   , 'ASC')
					->orderBy('etudiant.prenom', 'ASC');
	}
}
