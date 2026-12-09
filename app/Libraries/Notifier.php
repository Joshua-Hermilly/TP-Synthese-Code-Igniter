<?php

namespace App\Libraries;

use CodeIgniter\Email\Email;

/**
 * Centralise l'envoi des e-mails de l'application.
 * Les méthodes ne produisent aucune sortie : elles renvoient true/false
 * et c'est au contrôleur de décider quoi afficher à l'utilisateur.
 */
class Notifier
{
    public function __construct(private Email $email)
    {
    }

    /**
     * Prévient l'enseignant qu'un DS a été créé.
     *
     * @param array    $ds      id, date_ds, ressource_code, type_exam, duree_minutes
     * @param string[] $absents noms des étudiants absents
     */
    public function notifierNouveauDs(?string $to, string $prenom, array $ds, array $absents): bool
    {
        return $this->envoyer($to, 'Nouveau DS ajouté', 'emails/nouveau_ds', [
            'prenom'  => $prenom,
            'ds'      => $ds,
            'absents' => $absents,
        ]);
    }

    /**
     * Prévient l'enseignant qu'un DS a été modifié.
     *
     * @param array    $ancienDs  date_ds
     * @param array    $nouveauDs id, date_ds, type_exam, duree_minutes
     * @param string[] $absents   noms des étudiants absents
     */
    public function notifierDsModifie(?string $to, string $nom, array $ancienDs, array $nouveauDs, array $absents): bool
    {
        return $this->envoyer($to, 'DS modifié', 'emails/ds_modifie', compact('nom', 'ancienDs', 'nouveauDs', 'absents'));
    }

    /**
     * Prévient un étudiant qu'un rattrapage a été programmé.
     *
     * @param array $etudiant   prenom, nom, email
     * @param array $ds         date_ds
     * @param array $rattrapage date, heure, duree, salle, type
     */
    public function notifierNouveauRattrapage(array $etudiant, array $ds, array $rattrapage): bool
    {
        return $this->envoyer(
            $etudiant['email'],
            'Nouveau rattrapage le ' . $rattrapage['date'],
            'emails/rattrapage_nouveau',
            compact('etudiant', 'ds', 'rattrapage')
        );
    }

    /**
     * Prévient un étudiant qu'un rattrapage a été annulé.
     *
     * @param array $etudiant   prenom, nom, email
     * @param array $rattrapage date_rattrapage, date_ds
     */
    public function notifierRattrapageAnnule(array $etudiant, array $rattrapage): bool
    {
        return $this->envoyer(
            $etudiant['email'],
            'Rattrapage ANNULÉ pour le DS du ' . $rattrapage['date_ds'],
            'emails/rattrapage_annule',
            compact('etudiant', 'rattrapage')
        );
    }

    /**
     * Prévient un étudiant qu'un rattrapage a été modifié.
     *
     * @param array $etudiant   prenom, nom, email
     * @param array $rattrapage ressource, date, heure, duree, salle, type
     */
    public function notifierRattrapageModifie(array $etudiant, array $rattrapage): bool
    {
        return $this->envoyer(
            $etudiant['email'],
            'Modification du rattrapage le ' . $rattrapage['date'],
            'emails/rattrapage_modifie',
            compact('etudiant', 'rattrapage')
        );
    }

    /**
     * Envoie le lien de réinitialisation du mot de passe.
     *
     * @param array $utilisateur prenom, nom, email
     */
    public function notifierReinitialisationMdp(array $utilisateur, string $lien): bool
    {
        return $this->envoyer(
            $utilisateur['email'],
            'Réinitialisation de votre mot de passe',
            'emails/reinitialisation_mdp',
            compact('utilisateur', 'lien')
        );
    }

    /** Point d'envoi unique : pas d'echo, on journalise et on renvoie un booléen. */
    private function envoyer(?string $to, string $sujet, string $vue, array $data): bool
    {
        if (empty($to)) {
            log_message('error', 'Envoi du mail "{sujet}" impossible : destinataire vide.', ['sujet' => $sujet]);
            return false;
        }

        $this->email->clear();   // important : on réutilise l'instance dans les boucles
        $this->email->setTo($to);
        $this->email->setSubject($sujet);
        $this->email->setMessage(view($vue, $data));

        if ($this->email->send(false)) {
            return true;
        }

        log_message('error', 'Échec envoi mail à {to} : {debug}', [
            'to'    => $to,
            'debug' => $this->email->printDebugger(['headers']),
        ]);
        return false;
    }
}
