<?php

namespace App\Services;

use App\Enums\Etat;
use App\Enums\TypeExam;
use App\Models\AbsenceModel;
use App\Models\DsModel;
use App\Models\EtudiantModel;
use App\Models\RattrapageModel;
use App\Models\SalleModel;
use CodeIgniter\Pager\Pager;
use DateInterval;
use DateTime;

class RattrapageService extends BaseService
{
	private RattrapageModel $rattrapageModel;
	private DsModel $dsModel;
	private AbsenceModel $absenceModel;
	private EtudiantModel $etudiantModel;
	private SalleModel $salleModel;

	public function __construct()
	{
		parent::__construct();

		$this->rattrapageModel = new RattrapageModel();
		$this->dsModel         = new DsModel        ();
		$this->absenceModel    = new AbsenceModel   ();
		$this->etudiantModel   = new EtudiantModel  ();
		$this->salleModel      = new SalleModel     ();
	}

	public function getPagines(int $parPage, array $filtres = []): array
	{
		return $this->rattrapageModel->getPagines($parPage, $filtres);
	}

	public function getPager(): Pager
	{
		return $this->rattrapageModel->pager;
	}

	public function getDsAvecDetails(int $idDs): ?array
	{
		return $this->dsModel->getAvecDetails($idDs);
	}

	public function getRattrapageAvecDetails(int $idRattrapage): ?array
	{
		return $this->rattrapageModel->getAvecDetails($idRattrapage);
	}

	public function getAbsentsAvecConvocation(int $idDs, string $motCle): array
	{
		return $this->etudiantModel->getAbsentsAvecConvocation($idDs, $motCle);
	}

	public function getSelectionInitiale(int $idRattrapage, int $idDs): array
	{
		$selection = [];

		foreach ($this->etudiantModel->getAbsentsAvecConvocation($idDs, '') as $etudiant)
		{
			if ((int) $etudiant['id_rattrapage'] === $idRattrapage)
			{
				$selection[$etudiant['id']] = '1';
			}
		}

		return $selection;
	}

	public function getConvoquesDuDs(int $idDs, int $parPage, string $motCle): array
	{
		$etudiants = $this->etudiantModel->getConvoquesDuDs($idDs, $parPage, $motCle);

		return [
			'students' => $etudiants,
			'pager'    => $this->etudiantModel->pager,
		];
	}

	/*---------------------------------------------------*/
	/*                       SALLES                      */
	/*---------------------------------------------------*/

	public function getSallePourSelect(string $typeExam): array
	{
		return $this->salleModel->getPourSelect($typeExam);
	}

	public function verifierTypeSalle(string $numeroSalle, string $typeExam): ?string
	{
		$salle = $this->salleModel->getParNumero($numeroSalle);
		if (! $salle || TypeExam::tryFrom($typeExam) === null)
		{
			return null;
		}

		if ($salle['type_salle'] === $typeExam) return null;

		return 'La salleest ' . $salle['numero_salle'] . ' est de type "' . TypeExam::from($salle['type_salle'])->libelle() . '", alors que l\'évaluation est de type "' . TypeExam::from($typeExam)->libelle() . '".';
	}

	public function aDejaRattrapage(string $date, string $heure, string $duree, string $salle, ?int $idRattrapageExclu = null): bool
	{
		$creneau = $this->creneau($date, $heure, $duree);
		if ($creneau === null) return false;

		return $this->rattrapageModel->aDejaRattrapage($creneau[0], $creneau[1], $salle, $idRattrapageExclu);
	}

	/* Noms des élèves sélectionnés déjà convoqués à un autre rattrapage sur ce créneau (vide si aucun conflit) */
	public function getElevesDejaConvoques(string $date, string $heure, string $duree, array $codesEtudiants, ?int $idRattrapageExclu = null): array
	{
		$creneau = $this->creneau($date, $heure, $duree);
		if ($creneau === null) return [];

		$codes = $this->rattrapageModel->getElevesDejaConvoques($creneau[0], $creneau[1], $codesEtudiants, $idRattrapageExclu);

		return $this->etudiantModel->getNomsComplets($codes);
	}

	public function estEnseignentDs(string $enseignantCode, int $idDs) : bool
	{
		return $this->dsModel->estEnseignentDs($enseignantCode, $idDs);
	}

	public function estEnseignentRattrapage(string $enseignantCode, int $id) : bool
	{
		return $this->rattrapageModel->estEnseignentRattrapage($enseignantCode, $id);
	}

	public function creer(array $ds, array $donnees, array $justifications): int|false
	{
		$codesEligibles = array_fill_keys(
			array_column($this->etudiantModel->getAbsentsAvecJustifi((int) $ds['id_ds']), 'id'),
			true
		);
		$idRattrapage = $this->rattrapageModel->creer([
			'id_ds'           => (int) $ds['id_ds'],
			'code_enseignant' => $ds['enseignant_code'],
			'date_rattrapage' => $donnees['date'],
			'duree_minutes'   => parent::enMinutes($donnees['duration']),
			'heure_debut'     => $donnees['hour'],
			'etat'            => Etat::PREVU->value,
			'mail_envoye'     => false,
			'type_exam'       => $donnees['type'],
			'salle'           => $donnees['room'],
		]);

		if ($idRattrapage === false) return false;

		$codesConvoques = [];
		foreach ($justifications as $code => $valeur) 
		{
			if ($valeur === 'on' && isset($codesEligibles[$code]))
			{
				$codesConvoques[] = $code;
			}
		}

		$this->absenceModel->convoquer($idRattrapage, (int) $ds['id_ds'], $codesConvoques);
		$this->dsModel->recalculerEtat((int) $ds['id_ds']);
		$this->notifierCreation($idRattrapage, $ds, $donnees);
		$this->rattrapageModel->marquerMailEnvoye($idRattrapage);

		return $idRattrapage;
	}

	public function refuser(array $rattrapage): void
	{
		$idRattrapage = (int) $rattrapage['id_rattrapage'];
		$convoques = $this->etudiantModel->getConvoquesDuRattrapage($idRattrapage);

		$this->rattrapageModel->modifierEtat($idRattrapage, Etat::REFUSE);
		$this->absenceModel->deconvoquer($idRattrapage);
		$this->dsModel->recalculerEtat((int) $rattrapage['id_ds']);

		foreach ($convoques as $etudiant)
		{
			if (empty($etudiant['email'])) continue;

			service('notifier')->notifierRattrapageAnnule($etudiant, $rattrapage);
		}
	}

	public function modifier(int $idRattrapage, array $rattrapage, array $donnees, array $codesAffiches, array $codesConvoques): bool
	{
		$success = $this->rattrapageModel->modifier($idRattrapage, [
			'date_rattrapage' => $donnees['date'],
			'duree_minutes'   => $this->enMinutes($donnees['duration']),
			'heure_debut'     => $donnees['hour'],
			'salle'           => $donnees['room'],
			'type_exam'       => $donnees['type'],
			'etat'            => Etat::PREVU->value,
		]);

		if (! $success) return false;

		$idDs = (int) $rattrapage['id_ds'];
		$this->absenceModel->synchroniserConvocations($idRattrapage, $idDs, $codesAffiches, $codesConvoques);
		$this->dsModel->recalculerEtat($idDs);
		$this->notifierModification($idRattrapage, $rattrapage, $donnees);

		return true;
	}

	/* [début, fin] du rattrapage, ou null si la date ou l'heure est invalide */
	private function creneau(string $date, string $heure, string $duree): ?array
	{
		$debut = DateTime::createFromFormat('Y-m-d H:i', $date . ' ' . $heure);
		if ($debut === false) return null;

		[$h, $m] = explode(':', $duree);

		$fin = clone $debut;
		$fin->add(new DateInterval('PT' . (int) $h . 'H' . (int) $m . 'M'));

		return [$debut, $fin];
	}

	private function notifierCreation(int $idRattrapage, array $ds, array $donnees): void
	{
		$details = $this->detailsRattrapage($donnees);

		foreach ($this->etudiantModel->getConvoquesDuRattrapage($idRattrapage) as $etudiant)
		{
			if (empty($etudiant['email'])) continue;

			service('notifier')->notifierNouveauRattrapage($etudiant, $ds, $details);
		}
	}

	private function notifierModification(int $idRattrapage, array $rattrapage, array $donnees): void
	{
		$details = $this->detailsRattrapage($donnees, $rattrapage['code_ressource'] . ' ' . $rattrapage['nom_ressource']);

		foreach ($this->etudiantModel->getConvoquesDuRattrapage($idRattrapage) as $etudiant)
		{
			if (empty($etudiant['email'])) continue;

			service('notifier')->notifierRattrapageModifie($etudiant, $details);
		}
	}

	private function detailsRattrapage(array $donnees, ?string $ressource = null): array
	{
		return [
			'ressource' => $ressource,
			'date'      => $donnees['date'    ],
			'heure'     => $donnees['hour'    ],
			'duree'     => $donnees['duration'],
			'salle'     => $donnees['room'    ],
			'type'      => TypeExam::from($donnees['type'])->libelle(),
		];
	}
}