<?php

namespace App\Models;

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
	/*                        GET                       */
	/*--------------------------------------------------*/

	public function getNumeros(): array
	{
		return array_column($this->select('numero_salle')->ordreEtageNumero()->findAll(), 'numero_salle');
	}

	public function getToutesLesSalles() : array
	{
		return $this->ordreEtageNumero()->findAll();
	}

	public function creerSalle(array $donnees): int|false
	{
		$id = $this->insert($donnees);

		return $id === false ? false : (int) $id;
	}

	
	public function modifier(int $idSalle, array $donnees): bool
	{
		return $this->update($idSalle, $donnees);
	}

	public function supprimer(int $idSalle): bool
	{
		return (bool) $this->delete($idSalle);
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
