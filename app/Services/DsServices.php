<?php

namespace App\Services;

use App\Enums\Etat;
use App\Enums\TypeExam;
use App\Models\AbsenceModel;
use App\Models\DsModel;
use App\Models\EnseignantModel;
use App\Models\EtudiantModel;
use App\Models\RessourceModel;
use App\Models\SemestreModel;
use CodeIgniter\Pager\Pager;

class DsServices extends BaseService
{
	/*----------------------------------*/
	/*              ATTRIBUTS           */
	/*----------------------------------*/
	private const REGEX_HEURE = '/^(?:[01]\d|2[0-3]):[0-5]\d$/';

	private SemestreModel   $semestreModel;
	private RessourceModel  $ressourceModel;
	private EnseignantModel $enseignantModel;
	private DsModel         $dsModel;
	private EtudiantModel   $etudiantModel;
	private AbsenceModel    $absenceModel;

	public function __construct() 
	{
		parent::__construct();

		$this->semestreModel   = new   SemestreModel();
		$this->ressourceModel  = new  RessourceModel();
		$this->enseignantModel = new EnseignantModel();
		$this->dsModel         = new         DsModel();
		$this->etudiantModel   = new   EtudiantModel();
		$this->absenceModel    = new    AbsenceModel();
	}

	/*---------------------------------------------------*/
	/*                     ACCESSEURS                    */
	/*---------------------------------------------------*/

	public function fonctionEnseignant(string $code): ?string
	{
		return $this->enseignantModel->getFonction($code);
	}

	public function getDsAvecDetails(int $idDs): ?array
	{
		return $this->dsModel->getAvecDetails($idDs);
	}

	public function dsExiste(int $idDs): bool
	{
		return $this->dsModel->find($idDs) !== null;
	}

	public function getPagines(int $parPage, array $filtres = []): array
	{
		return $this->dsModel->getPagines($parPage, $filtres);
	}

	public function getPager(): Pager
	{
		return $this->dsModel->pager;
	}

	public function getAbsentsDuDs(int $idDs, int $parPage, string $motCle): array
	{
		$etudiants = $this->etudiantModel->getAbsentsDuDs($idDs, $parPage, $motCle);

		return [
			'students' => $etudiants,
			'pager'    => $this->etudiantModel->pager ];
	}

	public function getEtudiantsDuSemestre(string $codeSemestre, int $parPage, string $motCle): array
	{
		$etudiants = $this->etudiantModel->getEtudiantsDuSemestrePagines($codeSemestre, $parPage, $motCle);

		return [
			'students' => $etudiants,
			'pager'    => $this->etudiantModel->pager ];
	}

	public function getEtudiantsDuSemestreAvecAbsence(string $codeSemestre, int $idDs, int $parPage, string $motCle): array
	{
		$etudiants = $this->etudiantModel->getEtudiantsDuSemestreAvecAbsencePagines($codeSemestre, $idDs, $parPage, $motCle);

		return [
			'students' => $etudiants,
			'pager'    => $this->etudiantModel->pager ];
	}

	public function formulaireAjout(?string $semestre): array
	{
		$semestres = $this->semestreModel->getPourSelect();
		$semestre  = $semestre ?: (array_key_first($semestres) ?? '');

		$ressources = $this->ressourceModel->getParSemestrePourSelect($semestre);
		$ressource  = array_key_first($ressources) ?? '';

		$enseignants = $this->enseignantModel->getByRessourceSelect($ressource);
		$types       = TypeExam::pourSelect();

		return [
			'semesters' => $semestres,
			'resources' => $ressources,
			'teachers'  => $enseignants,
			'types'     => $types,
			'semester'  => [$semestre],
			'resource'  => [$ressource],
			'teacher'   => [array_key_first($enseignants) ?? ''],
			'type'      => [array_key_first($types) ?? ''] ];
	}

	/*---------------------------------------------------*/
	/*                     VALIDATION                    */
	/*---------------------------------------------------*/

	public function reglesAjout(): array
	{
		return [
			'semester' => 'required|in_list[' . implode(',', $this->semestreModel  ->getCodes()) . ']',
			'resource' => 'required|in_list[' . implode(',', $this->ressourceModel ->getCodes()) . ']',
			'teacher'  => 'required|in_list[' . implode(',', $this->enseignantModel->getCodes()) . ']' ] + $this->reglesModification();
	}

	public function reglesModification(): array
	{
		return [
			'date'     => 'required|valid_date',
			'type'     => 'required|in_list[' . TypeExam::pourInList() . ']',
			'duration' => 'required|regex_match[' . self::REGEX_HEURE . ']' ];
	}

	/*------------------------------------------------------*/
	/*                     MODIFICATEUR                     */
	/*------------------------------------------------------*/

	public function creer(array $post): int|false
	{
		$dureeMinutes = $this->enMinutes($post['duration']);

		$idDs = $this->dsModel->creer([
			'id_semestre'     => $this->semestreModel->getIdParCode($post['semester']),
			'date_ds'         => $post['date'],
			'duree_minutes'   => $dureeMinutes,
			'type_exam'       => $post['type'],
			'code_ressource'  => $post['resource'],
			'code_enseignant' => $post['teacher'],
			'etat'            => Etat::EN_ATTENTE-> value ]);

		if ($idDs === false)
		{
			return false;
		}

		$absents    = $this->enregistrerAbsences($idDs, $post);
		$enseignant = $this->enseignantModel->find($post['teacher']);

		service('notifier')->notifierNouveauDs(
			$enseignant['email' ] ?? null,
			$enseignant['prenom'] ?? '',
			[
				'id'             => $idDs,
				'date_ds'        => $post['date'],
				'ressource_code' => $post['resource'],
				'type_exam'      => TypeExam::from($post['type'])->libelle(),
				'duree_minutes'  => $dureeMinutes,
			],
			$this->etudiantModel->getNomsComplets($absents)
		);

		return $idDs;
	}

	public function modifier(array $ds, array $post): bool
	{
		$idDs         = (int) $ds['id_ds'];
		$dureeMinutes = $this->enMinutes($post['duration']);

		$ok = $this->dsModel->modifier($idDs, [	'date_ds' => $post['date'], 'duree_minutes' => $dureeMinutes,'type_exam' => $post['type'] ]);

		if (! $ok)
		{
			return false;
		}

		$absents = $this->enregistrerAbsences($idDs, $post);

		service('notifier')->notifierDsModifie(
			$ds['enseignant_email' ] ?? null,
			$ds['enseignant_prenom'] ?? '',
			['date_ds' => $ds['date_ds']],
			[
				'id'            => $idDs,
				'date_ds'       => $post['date'],
				'type_exam'     => TypeExam::from($post['type'])->libelle(),
				'duree_minutes' => $dureeMinutes,
			],
			$this->etudiantModel->getNomsComplets($absents)
		);

		return true;
	}

	public function refuserRattrapage(int $idDs): bool
	{
		return $this->dsModel->modifierEtat($idDs, Etat::REFUSE);
	}

	/*------------------------------------------------*/
	/*                      AJAX                      */
	/*------------------------------------------------*/

	public function ressourcesPourAjax(string $codeSemestre): array
	{
		return $this->ressourceModel->getParSemestrePourAjax($codeSemestre);
	}

	public function enseignantsParRessource(string $codeRessource): array
	{
		$resultat = [];
		foreach ($this->enseignantModel->getByRessource($codeRessource) as $enseignant)
		{
			$resultat[] = ['code' => $enseignant['code'], 'fullname' => $enseignant['nom_complet'] ];
		}

		return $resultat;
	}

	public function etudiantsPourAjax(string $codeSemestre, string $motCle): array
	{
		return $this->etudiantModel->getEtudiantsDuSemestrePourAjax($codeSemestre, $motCle);
	}

	/*-------------------------------------------------------*/
	/*                      UTILITAIRES                      */
	/*-------------------------------------------------------*/

	private function enregistrerAbsences(int $idDs, array $post): array
	{
		$absents   = array_keys((array) ($post['absent'  ] ?? []));
		$justifies = array_keys((array) ($post['justifie'] ?? []));

		$this->absenceModel->remplacerPourDs($idDs, $absents, $justifies);
		$this->dsModel->recalculerEtat($idDs);

		return $absents;
	}
}