<?php

namespace App\Libraries;

class Notifier
{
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
        return $this->envoyer($to, 'DS modifié', 'emails/ds_modifie', [
            'nom'       => $nom,
            'ancienDs'  => $ancienDs,
            'nouveauDs' => $nouveauDs,
            'absents'   => $absents,
        ]);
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
        return $this->envoyer($etudiant['email'], 'Nouveau rattrapage le ' . $rattrapage['date'], 'emails/rattrapage_nouveau', [
            'etudiant'   => $etudiant,
            'ds'         => $ds,
            'rattrapage' => $rattrapage,
        ]);
    }

    /**
     * Prévient un étudiant qu'un rattrapage a été annulé.
     *
     * @param array $etudiant   prenom, nom, email
     * @param array $rattrapage date_rattrapage, date_ds
     */
    public function notifierRattrapageAnnule(array $etudiant, array $rattrapage): bool
    {
        return $this->envoyer($etudiant['email'], 'Rattrapage ANNULÉ pour le DS du ' . $rattrapage['date_ds'], 'emails/rattrapage_annule', [
            'etudiant'   => $etudiant,
            'rattrapage' => $rattrapage,
        ]);
    }

    /**
     * Prévient un étudiant qu'un rattrapage a été modifié.
     *
     * @param array $etudiant   prenom, nom, email
     * @param array $rattrapage ressource, date, heure, duree, salle, type
     */
    public function notifierRattrapageModifie(array $etudiant, array $rattrapage): bool
    {
        return $this->envoyer($etudiant['email'], 'Modification du rattrapage le ' . $rattrapage['date'], 'emails/rattrapage_modifie', [
            'etudiant'   => $etudiant,
            'rattrapage' => $rattrapage,
        ]);
    }

    /**
     * Envoie le lien de réinitialisation du mot de passe.
     *
     * @param array $utilisateur prenom, nom, email
     */
    public function notifierReinitialisationMdp(array $utilisateur, string $lien): bool
    {
        return $this->envoyer($utilisateur['email'], 'Réinitialisation de votre mot de passe', 'emails/reinitialisation_mdp', [
            'utilisateur' => $utilisateur,
            'lien'        => $lien,
        ]);
    }

    private function envoyer(?string $to, string $sujet, string $vue, array $data): bool
    {
        if (empty($to))
        {
            return false;
        }

        $email = service('email', null, false);
        $email->setTo($to);
        $email->setSubject($sujet);
        $email->setMessage(view($vue, $data));

        if ($email->send())
        {
            return true;
        }

        return false;
    }
}
