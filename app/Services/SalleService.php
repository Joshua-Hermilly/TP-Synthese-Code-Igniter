<?php

namespace App\Services;

use App\Models\SalleModel;
use Override;

class SalleService extends BaseService
{
	/*---------------------------------------------------*/
	/*                      ATTRIBUTS                    */
	/*---------------------------------------------------*/

	private SalleModel $salleModel;

	public function __construct()
	{
		parent::__construct();

		$this->salleModel = new SalleModel();
	}

	/*---------------------------------------------------*/
	/*                     ACCESSEURS                    */
	/*---------------------------------------------------*/

	public function getSalles() : array
	{
		return $this->salleModel->getToutesLesSalles();
	}

	public function getNumerosSalles(): array
	{
		return $this->salleModel->getNumeros();
	}

	/*---------------------------------------------------*/
	/*                    MODIFICATEURS                  */
	/*---------------------------------------------------*/

	public function creerSalle(array $post): int|false
	{
		return $this->salleModel->creer($this->donneesSalle($post));
	}

	public function modifierSalle(int $idSalle, array $post): bool
	{
		return $this->salleModel->modifier($idSalle, $this->donneesSalle($post));
	}

	public function supprimerSalle(int $idSalle): bool
	{
		return $this->salleModel->supprimer($idSalle);
	}

	/*---------------------------------------------------*/
	/*                     VALIDATION                    */
	/*---------------------------------------------------*/

	public function reglesAjout(): array
	{
		return [
			'numero_salle' => 'required|alpha_numeric|max_length[10]|is_unique[salle.numero_salle]',
		] + $this->reglesCommunes();
	}

	public function reglesModification(int $idSalle): array
	{
		return [
			'numero_salle' => 'required|alpha_numeric|max_length[10]|is_unique[salle.numero_salle,id_salle,' . $idSalle . ']',
		] + $this->reglesCommunes();
	}

	/*---------------------------------------------------*/
	/*                     UTILITAIRES                   */
	/*---------------------------------------------------*/

	private function reglesCommunes(): array
	{
		return [
			'etage'      => 'required|integer',
			'type_salle' => 'required|max_length[5]',
			'a_machine'  => 'permit_empty|in_list[0,1]',
		];
	}

	private function donneesSalle(array $post): array
	{
		return [
			'numero_salle' => strtoupper(trim($post['numero_salle'])),
			'etage'        => (int) $post['etage'],
			'type_salle'   => strtoupper(trim($post['type_salle'])),
			'a_machine'    => ! empty($post['a_machine']),
		];
	}
}