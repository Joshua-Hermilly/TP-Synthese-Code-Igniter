<?php

namespace App\Models;

use CodeIgniter\Model;

class EtudiantModel extends Model
{
	/*----------------------------------*/
	/* ATTRIBUTS                        */
	/*----------------------------------*/
	protected $table            = 'etudiant';
	protected $primaryKey       = 'code';
	protected $useAutoIncrement = false;   
	protected $returnType       = 'array';
	protected $useTimestamps    = false;
	protected $allowedFields    = ['nom', 'prenom', 'email', 'classe', 'id_semestre'];
	protected array $casts      = ['absent'   => 'boolean','justifie' => 'boolean','rattrape' => 'boolean'];

	/*----------------------------------*/
	/* GET                              */
	/*----------------------------------*/
	public function getAbsentsAvecConvocation(int $idDs, int $parPage, ?string $motCle = null): array
	{
		return $this->avecPersonne()
					->select('a.absencejustifie AS justifie, a.id_rattrapage')
					->joinAbsence($idDs)
					->filtrerMotCle($motCle)
					->ordreAlphabetique()
					->paginate($parPage, 'default');
	}

	public function getAbsentsDuDs(int $idDs, int $parPage, ?string $motCle = null): array
	{
		return $this->avecPersonne()
					->select('(a.code IS NOT NULL) AS absent, a.absencejustifie AS justifie')
					->joinAbsence($idDs)
					->filtrerMotCle($motCle)
					->ordreAlphabetique()
					->paginate($parPage, 'default');
	}

	public function getConvoquesDuDs(int $idDs, int $parPage, ?string $motCle = null): array
	{
		return $this->avecPersonne()
					->select('a.absencejustifie AS justifie')
					->joinAbsence($idDs)
					->where('a.id_rattrapage IS NOT NULL')
					->filtrerMotCle($motCle)
					->ordreAlphabetique()
					->paginate($parPage, 'default');
	}

	public function getEtudiantsDuSemestreAvecAbsence(string $codeSemestre, ?int $idDs = null): array
	{
		$this->avecPersonne()->joinSemestre($codeSemestre)->ordreAlphabetique();

		if ($idDs !== null)
		{
			$this->select('(a.code IS NOT NULL) AS absent, a.absencejustifie AS justifie', false)
				 ->joinAbsence($idDs, 'left');
		}

		return $this->findAll();
	}

	public function getEtudiantsDuSemestrePagines(string $codeSemestre, int $parPage, ?string $motCle = null): array
	{
		return $this->avecPersonne()
					->joinSemestre($codeSemestre)
					->filtrerMotCle($motCle)
					->ordreAlphabetique()
					->paginate($parPage, 'default');
	}

	public function getConvoquesDuRattrapage(int $idRattrapage): array
	{
		return $this->avecPersonne()
					->select('a.absencejustifie AS justifie', false)
					->join('absence a', 'a.code = etudiant.code')
					->where('a.id_rattrapage', $idRattrapage)
					->ordreAlphabetique()
					->findAll();
	}

	public function getEtudiantsAvecAbsence(int $idDs, int $parPage, ?string $motCle = null): array
	{
		return $this->avecPersonne()
					->select('(a.code IS NOT NULL) AS absent, COALESCE(a.absencejustifie, FALSE) AS justifie', false)
					->joinAbsence($idDs, 'left')
					->filtrerMotCle($motCle)
					->orderBy('absent', 'DESC')
					->ordreAlphabetique()
					->paginate($parPage, 'default');
	}

	public function getEtudiantsDuSemestreAvecAbsencePagines(string $codeSemestre, int $idDs, int $parPage, ?string $motCle = null): array
	{
		return $this->avecPersonne()
					->select('(a.code IS NOT NULL) AS absent, a.absencejustifie AS justifie')
					->joinAbsence($idDs, 'left')
					->joinSemestre($codeSemestre)
					->filtrerMotCle($motCle)
					->orderBy('absent', 'DESC')
					->ordreAlphabetique()
					->paginate($parPage, 'default');
	}   

	public function getEtudiantsDuSemestrePourAjax(string $codeSemestre, ?string $motCle = null): array
	{
		return $this->select('etudiant.code AS id, personne.nom, personne.prenom, etudiant.classe')
					->join('personne', 'personne.code = etudiant.code')
					->joinSemestre($codeSemestre)
					->filtrerMotCle($motCle)
					->ordreAlphabetique()
					->findAll();
	}

	public function getCodesDuSemestre(string $codeSemestre): array
	{
		return array_column(
			$this->select('etudiant.code')->joinSemestre($codeSemestre)->findAll(),
			'code'
		);
	}

	public function getNomComplet(string $code): ?string
	{
		$ligne = $this->db->table('personne')
					  ->select("nom || ' ' || prenom AS nom_complet", false)
					  ->where('code', $code)
					  ->get()
					  ->getRowArray();

		return $ligne['nom_complet'] ?? null;
	}

	public function getNomsComplets(array $codes): array
	{
		if ($codes === []) return [];

		$lignes = $this->db->table('personne')
						->select("nom || ' ' || prenom AS nom_complet", false)
						->whereIn('code', $codes)
						->orderBy('nom', 'ASC')
						->orderBy('prenom', 'ASC')
						->get()
						->getResultArray();

		return array_column($lignes, 'nom_complet');
	}

	/*----------------------------------*/
	/* UTILITAIRES                      */
	/*----------------------------------*/
	protected function avecPersonne(): static
	{
		return $this->select('etudiant.code AS id, personne.nom, personne.prenom, personne.email, etudiant.classe')
					->join  ('personne', 'personne.code = etudiant.code');
	}

	private function joinAbsence(int $idDs, string $type = 'inner'): static
	{
		return $this->join('absence a', 'a.code = etudiant.code AND a.id_ds = ' . $idDs, $type);
	}

	private function joinSemestre(string $codeSemestre): static
	{
		return $this->join ('semestre s', 's.id_semestre = etudiant.id_semestre')
					->where('s.code', $codeSemestre);
	}

	private function filtrerMotCle(?string $motCle): static
	{
		if ($motCle !== null && $motCle !== '') 
		{
			$this->groupStart()
				   ->like  ('personne.nom'   , $motCle)
				   ->orLike('personne.prenom', $motCle)
				   ->orLike('etudiant.classe', $motCle)
				 ->groupEnd();
		}

		return $this;
	}

	private function ordreAlphabetique(): static
	{
		return $this->orderBy('personne.nom'   , 'ASC')
					->orderBy('personne.prenom', 'ASC');
	}
}
