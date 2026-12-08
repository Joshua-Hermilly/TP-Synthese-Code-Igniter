<?php

namespace App\Services;

use App\Enums\Etat;
use App\Enums\TypeExam;
use App\Models\AbsenceModel;
use App\Models\DsModel;
use App\Models\EtudiantModel;
use App\Models\RattrapageModel;
use CodeIgniter\Pager\Pager;
use Config\Services;

class RattrapageService extends BaseService
{
    private RattrapageModel $rattrapageModel;
    private DsModel $dsModel;
    private AbsenceModel $absenceModel;
    private EtudiantModel $etudiantModel;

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

    public function getSelects(): array
    {
        return parent::getSelects();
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

    public function creer(array $ds, array $donnees, array $justifications): int|false
    {
        $idRattrapage = $this->rattrapageModel->creer([
            'id_ds'           => (int) $ds['id_ds'],
            'code_enseignant' => $ds['enseignant_code'],
            'date_rattrapage' => $donnees['date'],
            'duree_minutes'   => $this->enMinutes($donnees['duration']),
            'heure_debut'     => $donnees['hour'],
            'etat'            => Etat::PREVU->value,
            'mail_envoye'     => false,
            'type_exam'       => $donnees['type'],
            'salle'           => $donnees['room'],
        ]);

        if ($idRattrapage === false) {
            return false;
        }

        $codesConvoques = [];
        foreach ($justifications as $code => $valeur) {
            if ($valeur === 'on') {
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

            $message = '<p>Bonjour ' . esc($etudiant['prenom']) . ' ' . esc($etudiant['nom']) . ',</p>'
                     . '<p>Le rattrapage initialement prévu le ' . esc($rattrapage['date_rattrapage'])
                     . ' pour le DS du ' . esc($rattrapage['date_ds']) . ' a été annulé.</p>'
                     . '<p>Cordialement,<br>L\'équipe MySGRDS</p>';

            $this->envoyerMail( $etudiant['email'], 'Rattrapage ANNULÉ pour le DS du ' . $rattrapage['date_ds'], $message );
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

    private function notifierCreation(int $idRattrapage, array $ds, array $donnees): void
    {
        foreach ($this->etudiantModel->getConvoquesDuRattrapage($idRattrapage) as $etudiant) 
		{
            if (empty($etudiant['email'])) continue;

            $message = '<p>Bonjour ' . esc($etudiant['prenom']) . ' ' . esc($etudiant['nom']) . ',</p>'
                     . '<p>Un rattrapage a été programmé pour le DS initialement prévu le '
                     . esc($ds['date_ds']) . '.</p>'
                     . $this->detailsRattrapage($donnees)
                     . '<p>Veuillez vous présenter à l\'heure indiquée.</p>'
                     . '<p>Cordialement,<br>L\'équipe MySGRDS</p>';

            $this->envoyerMail( $etudiant['email'], 'Nouveau Rattrapage le ' . $donnees['date'], $message );
        }
    }

    private function notifierModification(int $idRattrapage, array $rattrapage, array $donnees): void
    {
        foreach ($this->etudiantModel->getConvoquesDuRattrapage($idRattrapage) as $etudiant) 
		{
            if (empty($etudiant['email'])) continue;

			$ressource = $rattrapage['code_ressource'] . ' ' . $rattrapage['nom_ressource'];
            $message = '<p>Bonjour ' . esc($etudiant['prenom']) . ' ' . esc($etudiant['nom']) . ',</p>'
                     . '<p>Le rattrapage initialement prévu a été modifié. Voici les nouveaux détails :</p>'
                     . $this->detailsRattrapage($donnees, $ressource)
                     . '<p>Veuillez vous présenter à l\'heure indiquée.</p>'
                     . '<p>Cordialement,<br>L\'équipe MySGRDS</p>';

			$this->envoyerMail( $etudiant['email'], 'Modification Rattrapage le ' . $donnees['date'], $message );
        }
    }

    private function detailsRattrapage(array $donnees, ?string $ressource = null): string
    {
        $details = '<p><b>Détails du rattrapage :</b><br>';
        if ($ressource !== null) 
		{
            $details .= 'Ressource : ' . esc($ressource) . '<br>';
        }

        return $details
            . 'Date : '  . esc($donnees['date'    ]) . '<br>'
            . 'Heure : ' . esc($donnees['hour'    ]) . '<br>'
            . 'Durée : ' . esc($donnees['duration']) . '<br>'
            . 'Salle : ' . esc($donnees['room'    ]) . '<br>'
            . 'Type : '  . esc(TypeExam::from($donnees['type'])->libelle()) . '</p>';
    }

    private function envoyerMail(string $destinataire, string $sujet, string $message): void
    {
        $email = Services::email();
        $email->setTo($destinataire);
        $email->setSubject($sujet);
        $email->setMessage($message);

        if (! $email->send()) 
		{
            log_message('error', 
			            'Échec de l\'envoi d\'un e-mail de rattrapage : {errors}', 
						['errors' => $email->printDebugger(['headers'])]
					   );
        }
    }

    private function enMinutes(string $duree): int
    {
        [$heures, $minutes] = explode(':', $duree);

        return (int) $heures * 60 + (int) $minutes;
    }
}
