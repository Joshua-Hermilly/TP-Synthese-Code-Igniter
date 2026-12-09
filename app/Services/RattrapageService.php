<?php

namespace App\Services;

use App\Enums\Etat;
use App\Enums\TypeExam;
use App\Models\AbsenceModel;
use App\Models\DsModel;
use App\Models\EtudiantModel;
use App\Models\RattrapageModel;
use App\Libraries\Notifier;
use CodeIgniter\Pager\Pager;
use DateInterval;
use DateTime;

class RattrapageService extends BaseService
{
	private RattrapageModel $rattrapageModel;
	private DsModel $dsModel;
	private AbsenceModel $absenceModel;
	private EtudiantModel $etudiantModel;

	/** Nombre d'e-mails non envoyés lors de la dernière opération (creer / refuser / modifier). */
	private int $echecsMail = 0;

	/**
	 * Nombre d'e-mails qui n'ont pas pu être envoyés lors de la dernière opération.
	 * Le contrôleur s'en sert pour avertir l'utilisateur.
	 */
	public function getEchecsMail(): int
	{
		return $this->echecsMail;
	}

	public function __construct()
	{
		parent::__construct();

		$this->rattrapageModel = new RattrapageModel();
		$this->dsModel         = new DsModel        ();
		$this->absenceModel    = new AbsenceModel   ();
		$this->etudiantModel   = new EtudiantModel  ();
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

	public function getAbsentsAvecConvocation(int $idDs, int $parPage, string $motCle): array
	{
		$etudiants = $this->etudiantModel->getAbsentsAvecConvocation($idDs, $parPage, $motCle);

		return [
			'students' => $etudiants,
			'pager'    => $this->etudiantModel->pager,
		];
	}

	public function getConvoquesDuDs(int $idDs, int $parPage, string $motCle): array
	{
		$etudiants = $this->etudiantModel->getConvoquesDuDs($idDs, $parPage, $motCle);

		return [
			'students' => $etudiants,
			'pager'    => $this->etudiantModel->pager,
		];
	}

	public function aDejaRattrapage(string $date, string $heure, string $duree, string $salle): bool
	{
		$debut = DateTime::createFromFormat('Y-m-d H:i', $date . ' ' . $heure);
		if ($debut === false) return false;

		[$h, $m] = explode(':', $duree);

		$fin = clone $debut;
		$fin->add(new DateInterval('PT' . (int) $h . 'H' . (int) $m . 'M'));

		return $this->rattrapageModel->aDejaRattrapage($debut, $fin, $salle);
	} 

	public function creer(array $ds, array $donnees, array $justifications): int|false
	{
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
			if ($valeur === 'on') 
			{
				$codesConvoques[] = $code;
			}
		}

		$this->absenceModel->convoquer($idRattrapage, (int) $ds['id_ds'], $codesConvoques);
		$this->dsModel->recalculerEtat((int) $ds['id_ds']);
		$this->notifierCreation($idRattrapage, $ds, $donnees);

		// On ne marque le rattrapage "mail envoyé" que si tous les mails sont partis
		if ($this->echecsMail === 0)
		{
			$this->rattrapageModel->marquerMailEnvoye($idRattrapage);
		}

		return $idRattrapage;
	}

	public function refuser(array $rattrapage): void
	{
		$idRattrapage = (int) $rattrapage['id_rattrapage'];
		$convoques = $this->etudiantModel->getConvoquesDuRattrapage($idRattrapage);

		$this->rattrapageModel->modifierEtat($idRattrapage, Etat::REFUSE);
		$this->absenceModel->deconvoquer($idRattrapage);
		$this->dsModel->recalculerEtat((int) $rattrapage['id_ds']);

		// Mails aux anciens convoqués (le HTML est dans app/Views/emails/rattrapage_annule.php)
		$this->echecsMail = 0;
		$notifier = $this->notifier();

		foreach ($convoques as $etudiant)
		{
			if (empty($etudiant['email'])) continue;

			if (! $notifier->notifierRattrapageAnnule($etudiant, $rattrapage))
			{
				$this->echecsMail++;
			}
		}
	}

	public function modifier(int $idRattrapage, array $rattrapage, array $donnees, array $codesConvoques): bool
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
		$this->absenceModel->synchroniserConvocations($idRattrapage, $idDs, $codesConvoques);
		$this->dsModel->recalculerEtat($idDs);
		$this->notifierModification($idRattrapage, $rattrapage, $donnees);

		return true;
	}

	/**
	 * Mails aux convoqués d'un nouveau rattrapage (le HTML est dans app/Views/emails/rattrapage_nouveau.php)
	 */
	private function notifierCreation(int $idRattrapage, array $ds, array $donnees): void
	{
		$this->echecsMail = 0;
		$notifier = $this->notifier();
		$details  = $this->detailsRattrapage($donnees);

		foreach ($this->etudiantModel->getConvoquesDuRattrapage($idRattrapage) as $etudiant)
		{
			if (empty($etudiant['email'])) continue;

			if (! $notifier->notifierNouveauRattrapage($etudiant, $ds, $details))
			{
				$this->echecsMail++;
			}
		}
	}

	/**
	 * Mails aux convoqués d'un rattrapage modifié (le HTML est dans app/Views/emails/rattrapage_modifie.php)
	 */
	private function notifierModification(int $idRattrapage, array $rattrapage, array $donnees): void
	{
		$this->echecsMail = 0;
		$notifier = $this->notifier();
		$details  = $this->detailsRattrapage($donnees, $rattrapage['code_ressource'] . ' ' . $rattrapage['nom_ressource']);

		foreach ($this->etudiantModel->getConvoquesDuRattrapage($idRattrapage) as $etudiant)
		{
			if (empty($etudiant['email'])) continue;

			if (! $notifier->notifierRattrapageModifie($etudiant, $details))
			{
				$this->echecsMail++;
			}
		}
	}

	/**
	 * Détails du rattrapage (depuis le formulaire) dans le format attendu par les vues de mail
	 */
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

	private function notifier(): Notifier
	{
		return service('notifier');
	}
}
