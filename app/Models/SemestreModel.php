<?php

namespace App\Models;

use CodeIgniter\Model;

class SemestreModel extends Model
{
	/*----------------------------------*/
	/* ATTRIBUTS                        */
	/*----------------------------------*/
	
	protected $table            = 'semestre';
	protected $primaryKey       = 'id_semestre';
	protected $useAutoIncrement = true;
	protected $returnType       = 'array';
	protected $useTimestamps    = false;
	protected $allowedFields    = ['code', 'annee'];

	/*----------------------------------*/
	/* SEMESTRES ( GET )                */
	/*----------------------------------*/

	public function getPourSelect(): array
	{
		$codes = $this->getCodes();

		return array_combine($codes, $codes);
	}

	public function getPourSelectParId(): array
	{
		return array_column($this->orderBy('code', 'ASC')->findAll(), 'code', 'id_semestre');
	}

	public function getCodes(): array
	{
		$codes = $this->select('code')->orderBy('code', 'ASC')->findAll();

		return array_column( $codes, 'code' );
	}

	public function getIdParCode(string $codeSemestre): ?int
	{
		$semestre = $this->select('id_semestre')
						 ->where ('code', $codeSemestre)
						 ->first();

		return $semestre ? (int) $semestre['id_semestre'] : null;
	}

	public function getPourSelectParId(): array
	{
		return array_column($this->orderBy('code', 'ASC')->findAll(), 'code', 'id_semestre');
	}
}