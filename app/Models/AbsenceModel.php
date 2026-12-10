<?php

namespace App\Models;

use CodeIgniter\Model;

class AbsenceModel extends Model
{
	/*----------------------------------*/
	/* ATTRIBUTS                        */
	/*----------------------------------*/
	protected $table            = 'absence';
	protected $primaryKey       = 'id_ds';
	protected $useAutoIncrement = false;
	protected $returnType       = 'array';
	protected $useTimestamps    = false;
	protected $allowedFields    = ['id_ds', 'code_etudiant', 'absence_justifiee', 'id_rattrapage'];
	protected array $casts      = [ 'absence_justifiee' => 'boolean'];

	/*----------------------------------*/
	/* GET                              */
	/*----------------------------------*/
	public function getParDs(int $idDs): array
	{
		return $this->ByIdDs($idDs)->findAll();
	}

	public function compterParDs(int $idDs): int
	{
		return $this->ByIdDs($idDs)->countAllResults();
	}

	public function compterJustifieesParDs(int $idDs): int
	{
		return $this->ByIdDs($idDs)
					->where('absence_justifiee', true)
					->countAllResults();
	}

	public function estAbsent(int $idDs, string $codeEtudiant): bool
	{
		return $this->ByEtdEtDs($idDs, $codeEtudiant)->countAllResults() > 0;
	}

	/*----------------------------------*/
	/* SET                              */
	/*----------------------------------*/
	public function ajouter(int $idDs, string $codeEtudiant, bool $justifiee = false): bool
	{
		$absence = [
			'id_ds'             => $idDs,
			'code_etudiant'     => $codeEtudiant,
			'absence_justifiee' => $justifiee,
		];

		return $this->insert($absence, false);
	}

	public function remplacerPourDs(int $idDs, array $absents, array $justifies): bool
	{
		$lignes = [];
		foreach ($absents as $code)
		{
			$lignes[] = [
				'id_ds'             => $idDs,
				'code_etudiant'     => $code,
				'absence_justifiee' => in_array($code, $justifies),
			];
		}

		$this->db->transStart();
		$this->ByIdDs($idDs)->delete();

		if (! empty($lignes)) $this->insertBatch($lignes);
		$this->db->transComplete();

		return $this->db->transStatus();
	}

	public function supprimer(int $idDs, string $codeEtudiant): bool
	{
		return $this->ByEtdEtDs($idDs, $codeEtudiant)->delete();
	}

	public function modifierJustification(int $idDs, string $codeEtudiant, bool $justifiee): bool
	{
		return $this->ByEtdEtDs($idDs, $codeEtudiant)
					->set('absence_justifiee', $justifiee)
					->update();
	}

	/*----------------------------------*/
	/* CONVOCATIONS ( SET )             */
	/*----------------------------------*/
	public function convoquer(int $idRattrapage, int $idDs, array $codesEtudiants): void
	{
		if ($codesEtudiants === []) return;

		$this->ByIdDs($idDs)
			 ->whereIn('code_etudiant', $codesEtudiants)
			 ->set('id_rattrapage', $idRattrapage)
			 ->update();
	}

	public function deconvoquer(int $idRattrapage, ?array $codesEtudiants = null): void
	{
		if ($codesEtudiants === []) return;

		$this->where('id_rattrapage', $idRattrapage);

		if ($codesEtudiants !== null) $this->whereIn('code_etudiant', $codesEtudiants);

		$this->set('id_rattrapage', null)->update();
	}

	// Ne touche qu'aux étudiants affichés : les convocations des autres (masqués par la recherche) sont conservées
	public function synchroniserConvocations(int $idRattrapage, int $idDs, array $codesAffiches, array $codesConvoques): bool
	{
		$this->db->transStart();
		$this->deconvoquer($idRattrapage, $codesAffiches);
		$this->convoquer  ($idRattrapage, $idDs, array_intersect($codesConvoques, $codesAffiches));
		$this->db->transComplete();

		return $this->db->transStatus();
	}

	/*----------------------------------*/
	/* UTILITAIRES                      */
	/*----------------------------------*/
	private function ByIdDs(int $idDs): static
	{
		return $this->where('id_ds', $idDs);
	}

	private function ByEtdEtDs(int $idDs, string $codeEtudiant): static
	{
		return $this->where('id_ds', $idDs)
					->where('code_etudiant', $codeEtudiant);
	}
}