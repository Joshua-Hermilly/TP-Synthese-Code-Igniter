<?php

namespace App\Services;

use App\Enums\TypeExam;
use App\Models\SalleModel;
use CodeIgniter\Pager\Pager;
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

	public function getPagines(int $parPage): array
	{
		return $this->salleModel->getPagines($parPage);
	}

	public function getPager(): Pager
	{
		return $this->salleModel->pager;
	}

	public function getSalle(int $idSalle): ?array
	{
		return $this->salleModel->find($idSalle);
	}

	public function getNumerosSalles(): array
	{
		return $this->salleModel->getNumeros();
	}

	public function getTypesSalle(): array
	{
		return TypeExam::pourSelect();
	}

	public function estUtilisee(int $idSalle): bool
	{
		$salle = $this->salleModel->find($idSalle);

		return $salle !== null && $this->salleModel->estUtilisee($salle['numero_salle']);
	}

	/*---------------------------------------------------*/
	/*                    MODIFICATEURS                  */
	/*---------------------------------------------------*/

	public function creerSalle(array $post): int|false
	{
		return $this->salleModel->creerSalle($this->donneesSalle($post));
	}

	public function modifierSalle(int $idSalle, array $post): bool
	{
		return $this->salleModel->modifierSalle($idSalle, $this->donneesSalle($post));
	}

	public function supprimerSalle(int $idSalle): bool
	{
		if ($this->estUtilisee($idSalle))
		{
			return false;
		}

		return $this->salleModel->supprimerSalle($idSalle);
	}

	/*---------------------------------------------------*/
	/*                     VALIDATION                    */
	/*---------------------------------------------------*/

	public function regles(): array
	{
		return [
			'numero_salle' => 'required|alpha_numeric|max_length[10]',
			'etage'        => 'required|integer',
			'type_salle'   => 'required|in_list[' . TypeExam::pourInList() . ']',
			'a_machine'    => 'permit_empty|in_list[0,1]',
		];
	}

	public function existeDeja(array $post, ?int $idExclu = null): bool
	{
		$donnees = $this->donneesSalle($post);

		return $this->salleModel->existe($donnees['numero_salle'], $idExclu);
	}

	/*---------------------------------------------------*/
	/*                     UTILITAIRES                   */
	/*---------------------------------------------------*/

	private function donneesSalle(array $post): array
	{
		return [
			'numero_salle' => strtoupper(trim($post['numero_salle'])),
			'etage'        => (int) $post['etage'],
			'type_salle'   => $post['type_salle'],
			'a_machine'    => ! empty($post['a_machine']),
		];
	}
}