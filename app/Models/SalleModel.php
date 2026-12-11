<?php

namespace App\Models;

use App\Enums\TypeExam;
use CodeIgniter\Model;

class SalleModel extends Model
{
	/*--------------------------------------------------*/
	/*                     ATTRIBUTS                    */
	/*--------------------------------------------------*/

    protected $table            = 'salle';
    protected $primaryKey       = 'id_salle';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id_salle', 'numero_salle', 'etage' , 'type_salle' , 'a_machine'];
	protected array $casts      = ['etage' => 'integer', 'a_machine' => 'boolean'];


	/*--------------------------------------------------*/
	/*                     ACCESSEURS                   */
	/*--------------------------------------------------*/

	public function getNumeros(): array
	{
		return array_column($this->select('numero_salle')->ordreEtageNumero()->findAll(), 'numero_salle');
	}

	public function getToutesLesSalles() : array
	{
		return $this->ordreEtageNumero()->findAll();
	}

	public function getParNumero(string $numeroSalle): ?array
	{
		return $this->where('numero_salle', $numeroSalle)->first();
	}

	public function getPourSelect(): array
	{
		$options = [];
		foreach ($this->ordreEtageNumero()->findAll() as $salle)
		{
			$options[$salle['numero_salle']] = 'Salle ' . $salle['numero_salle'] . ' au ' . $salle['etage'] . ' ème étage (' . TypeExam::from($salle['type_salle'])->libelle() . ')';
		}

		return $options;
	}

	public function estUtilisee(string $numeroSalle): bool
	{
		return $this->db->table('rattrapage')->where('salle', $numeroSalle)->countAllResults() > 0;
	}

	/*--------------------------------------------------*/
	/*                   MODIFICATEURS                  */
	/*--------------------------------------------------*/

	public function creerSalle(array $donnees): int|false
	{
		$id = $this->insert($donnees);

		return $id === false ? false : (int) $id;
	}

	public function modifierSalle(int $idSalle, array $donnees): bool
	{
		return $this->update($idSalle, $donnees);
	}

	public function supprimerSalle(int $idSalle): bool
	{
		return (bool) $this->delete($idSalle);
	}

	public function existe(string $numero, int $etage, ?int $idExclu = null): bool
	{
		$this->where('numero_salle', $numero)->where('etage', $etage);

		if ($idExclu !== null)
		{
			$this->where('id_salle !=', $idExclu);
		}

		return $this->countAllResults() > 0;
	}

	/*--------------------------------------------------*/
	/*                     UTILIATIAIRE                 */
	/*--------------------------------------------------*/

	private function ordreEtageNumero(): static
	{
		return $this->orderBy('etage'       , 'ASC')
					->orderBy('numero_salle', 'ASC');
	}
}
