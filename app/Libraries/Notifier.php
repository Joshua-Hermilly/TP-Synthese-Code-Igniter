<?php

namespace App\Libraries;

class Notifier
{
    public function notifierNouveauDs(?string $to, string $prenom, array $ds, array $absents): bool
    {
        $message = '<p>Bonjour ' . esc($prenom) . ',</p>'
            . '<p>Un nouveau DS a été ajouté avec succès.</p>'
            . '<p><b>Détails de l\'examen :</b><br>'
            . 'Date      : ' . esc($ds['date_ds'               ]) . '<br>'
            . 'Ressource : ' . esc($ds['ressource_code'        ]) . '<br>'
            . 'Type      : ' . esc($ds['type_exam'             ]) . '<br>'
            . 'Durée     : ' . esc($ds['duree_minutes'         ]) . ' minutes</p>'
            . '<p><a href="' . base_url('ds/detail/' . $ds['id']) . '">Voir le DS</a></p>'
            . $this->listeAbsents($absents)
            . '<p>Cordialement,<br>L\'équipe MySGRDS.</p>';

        return $this->envoyer($to, 'Nouveau DS ajouté', $message);
    }

    public function notifierDsModifie(?string $to, string $nom, array $ancienDs, array $nouveauDs, array $absents): bool
    {
        $message = '<p>Bonjour ' . esc($nom) . ',</p>'
            . '<p>Le DS prévu le ' . esc($ancienDs['date_ds']) . ' a été modifié.</p>'
            . '<p><b>Nouveaux détails de l\'examen :</b><br>'
            . 'Date  : ' . esc($nouveauDs['date_ds'      ]) . '<br>'
            . 'Type  : ' . esc($nouveauDs['type_exam'    ]) . '<br>'
            . 'Durée : ' . esc($nouveauDs['duree_minutes']) . ' minutes</p>'
            . '<p><a href="' . base_url('ds/detail/' . $nouveauDs['id']) . '">Voir le DS</a></p>'
            . $this->listeAbsents($absents)
            . '<p>Cordialement,<br>L\'équipe MySGRDS.</p>';

        return $this->envoyer($to, 'DS modifié', $message);
    }

    public function notifierNouveauRattrapage(array $etudiant, array $ds, array $rattrapage): bool
    {
        $message = '<p>Bonjour ' . esc($etudiant['prenom']) . ' ' . esc($etudiant['nom']) . ',</p>'
            . '<p>Un rattrapage a été programmé pour le DS initialement prévu le ' . esc($ds['date_ds']) . '.</p>'
            . '<p><b>Détails du rattrapage :</b><br>'
            . 'Date  : ' . esc($rattrapage['date' ]) . '<br>'
            . 'Heure : ' . esc($rattrapage['heure']) . '<br>'
            . 'Durée : ' . esc($rattrapage['duree']) . '<br>'
            . 'Salle : ' . esc($rattrapage['salle']) . '<br>'
            . 'Type  : ' . esc($rattrapage['type' ]) . '</p>'
            . '<p>Veuillez vous présenter à l\'heure indiquée.</p>'
            . '<p>Cordialement,<br>L\'équipe MySGRDS.</p>';

        return $this->envoyer($etudiant['email'], 'Nouveau rattrapage le ' . $rattrapage['date'], $message);
    }

    public function notifierRattrapageAnnule(array $etudiant, array $rattrapage): bool
    {
        $message = '<p>Bonjour ' . esc($etudiant['prenom']) . ' ' . esc($etudiant['nom']) . ',</p>'
            . '<p>Le rattrapage initialement prévu le ' . esc($rattrapage['date_rattrapage'])
            . ' pour le DS du ' . esc($rattrapage['date_ds']) . ' a été annulé.</p>'
            . '<p>Cordialement,<br>L\'équipe MySGRDS.</p>';

        return $this->envoyer($etudiant['email'], 'Rattrapage ANNULÉ pour le DS du ' . $rattrapage['date_ds'], $message);
    }

    public function notifierRattrapageModifie(array $etudiant, array $rattrapage): bool
    {
        $message = '<p>Bonjour ' . esc($etudiant['prenom']) . ' ' . esc($etudiant['nom']) . ',</p>'
            . '<p>Le rattrapage initialement prévu a été modifié. Voici les nouveaux détails :</p>'
            . '<p><b>Détails du rattrapage :</b><br>'
            . 'Ressource : ' . esc($rattrapage['ressource']) . '<br>'
            . 'Date  : ' . esc($rattrapage['date']) . '<br>'
            . 'Heure : ' . esc($rattrapage['heure']) . '<br>'
            . 'Durée : ' . esc($rattrapage['duree']) . '<br>'
            . 'Salle : ' . esc($rattrapage['salle']) . '<br>'
            . 'Type  : ' . esc($rattrapage['type']) . '</p>'
            . '<p>Veuillez vous présenter à l\'heure indiquée.</p>'
            . '<p>Cordialement,<br>L\'équipe MySGRDS.</p>';

        return $this->envoyer($etudiant['email'], 'Modification du rattrapage le ' . $rattrapage['date'], $message);
    }

    public function notifierReinitialisationMdp(array $utilisateur, string $lien): bool
    {
        $message = '<p>Bonjour ' . esc($utilisateur['prenom']) . ' ' . esc($utilisateur['nom']) . ',</p>'
            . '<p>Vous avez demandé la réinitialisation de votre mot de passe.<br>'
            . 'Cliquez sur le lien ci-dessous (valable 1 heure) :</p>'
            . '<p><a href="' . esc($lien, 'attr') . '">Réinitialiser mon mot de passe</a></p>'
            . '<p>Si vous n\'êtes pas à l\'origine de cette demande, ignorez ce message.</p>';

        return $this->envoyer($utilisateur['email'], 'Réinitialisation de votre mot de passe', $message);
    }

    public function notifierInvitation(array $enseignant, string $lien, int $dureeHeures): bool
    {
        $message = '<p>Bonjour ' . esc($enseignant['prenom']) . ' ' . esc($enseignant['nom']) . ',</p>'
            . '<p>Un compte a été créé pour vous (identifiant : ' . esc($enseignant['username']) . ').<br>'
            . 'Cliquez sur le lien ci-dessous pour définir votre mot de passe (valable ' . $dureeHeures . ' heures) :</p>'
            . '<p><a href="' . esc($lien, 'attr') . '">Définir mon mot de passe</a></p>'
            . '<p>Cordialement,<br>L\'équipe MySGRDS.</p>';

        return $this->envoyer($enseignant['email'], 'Création de votre compte', $message);
    }

    private function listeAbsents(array $absents): string
    {
        if (empty($absents))
        {
            return '<p>Aucun étudiant absent.</p>';
        }

        $liste = '<p>Les participants aux rattrapages sont :</p><ul>';
        foreach ($absents as $nom)
        {
            $liste .= '<li>' . esc($nom) . '</li>';
        }

        return $liste . '</ul>';
    }

    private function envoyer(?string $to, string $sujet, string $message): bool
    {
        if (empty($to))
        {
            return false;
        }

        $config = config('Email');
        $from   = $config->fromEmail ?: $config->SMTPUser;

        $email = service('email', null, false);
        $email->setFrom($from, $config->fromName);
        $email->setTo($to);
        $email->setSubject($sujet);
        $email->setMessage($message);

        if ($email->send(false))
        {
            return true;
        }
		
        return false;
    }
}
