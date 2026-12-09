<?php

namespace App\Services;

use App\Models\EnseignantModel;
use App\Models\RessourceModel;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;
use Config\Services;

class ProfilService
{
	/*----------------------------------*/
	/* ATTRIBUTS                        */
	/*----------------------------------*/
	private const DOSSIER_PHOTOS     = 'assets/images/profil';
	private const DUREE_INVITATION_H = 48;

	private EnseignantModel $enseignantModel;
	private RessourceModel  $ressourceModel;

	public function __construct()
	{
		$this->enseignantModel = model(EnseignantModel::class);
		$this->ressourceModel  = model(RessourceModel::class );
	}

	/*----------------------------------*/
	/* GET                              */
	/*----------------------------------*/
	public function getEnseignant(string $code): ?array
	{
		return $this->enseignantModel->find($code);
	}

	public function getCodesRessources(string $code): array
	{
		return array_column($this->enseignantModel->getRessources($code), 'code_ressource');
	}

	public function getRessourcesDuSemestre(string $codeSemestre): array
	{
		return $this->ressourceModel->getParSemestrePourAjax($codeSemestre);
	}

	/*----------------------------------*/
	/* PROFIL                           */
	/*----------------------------------*/
	public function modifierInfos(string $code, array $infos, ?UploadedFile $photo = null): ?string
	{
		$donnees = [
			'nom'    => $infos['nom'],
			'prenom' => $infos['prenom'],
			'email'  => $infos['email'],
		];

		$cheminPhoto = null;
		if ($this->photoValide($photo))
		{
			$cheminPhoto      = $this->enregistrerPhoto($code, $photo);
			$donnees['photo'] = $cheminPhoto;
		}

		$this->enseignantModel->modifier($code, $donnees);

		return $cheminPhoto;
	}

	/*----------------------------------*/
	/* MOT DE PASSE                     */
	/*----------------------------------*/
	public function changerMotDePasse(string $code, string $actuel, string $nouveau): bool
	{
		$enseignant = $this->getEnseignant($code);

		if ($enseignant === null || ! password_verify($actuel, $enseignant['motdepasse'])) return false;

		return $this->enseignantModel->modifier($code, ['motdepasse' => password_hash($nouveau, PASSWORD_DEFAULT)]);
	}

	/*----------------------------------*/
	/* ENSEIGNANTS ( DE )               */
	/*----------------------------------*/
	/**
	 * Crée l'enseignant avec un mot de passe aléatoire (inconnu de tous)
	 * et un jeton qui lui servira à définir son propre mot de passe.
	 * Retourne le jeton, ou null si l'insertion a échoué.
	 */
	public function creerEnseignant(array $infos): ?string
	{
		$jeton = bin2hex(random_bytes(16));

		$cree = $this->enseignantModel->creer([
			'code'          => $infos['username'],
			'nom'           => $infos['nom'],
			'prenom'        => $infos['prenom'],
			'email'         => $infos['email'],
			'fonction'      => 'ENS',
			'motdepasse'    => password_hash(bin2hex(random_bytes(32)), PASSWORD_DEFAULT),
			'reset_token'   => $jeton,
			'reset_expires' => Time::now()->addHours(self::DUREE_INVITATION_H),
		]);

		return $cree ? $jeton : null;
	}

	/*----------------------------------*/
	/* MAILS                            */
	/*----------------------------------*/
	public function envoyerInvitation(array $infos, string $jeton): bool
	{
		$lien = site_url('reinitialiser/' . $jeton);

		$message = 'Bonjour ' . esc($infos['prenom']) . ' ' . esc($infos['nom']) . ',<br><br>'
		         . 'Un compte a été créé pour vous (identifiant : ' . esc($infos['username']) . ').<br>'
		         . 'Cliquez sur le lien ci-dessous pour définir votre mot de passe '
		         . '(valable ' . self::DUREE_INVITATION_H . ' heures) :<br><br>'
		         . '<a href="' . $lien . '">Définir mon mot de passe</a>';

		return $this->envoyerMail($infos['email'], 'Création de votre compte', $message);
	}

	private function envoyerMail(string $destinataire, string $sujet, string $message): bool
	{
		$email = Services::email();
		$email->setTo($destinataire);
		$email->setSubject($sujet);
		$email->setMessage($message);

		if ($email->send()) return true;

		log_message('error', 'Échec de l\'envoi d\'un e-mail : {errors}',
		            ['errors' => $email->printDebugger(['headers'])]);

		return false;
	}

	/*----------------------------------*/
	/* RESSOURCES                       */
	/*----------------------------------*/
	public function remplacerRessources(string $code, array $codesRessources): bool
	{
		// On ne garde que les codes qui existent vraiment
		$codesValides = array_intersect($codesRessources, $this->ressourceModel->getCodes());

		return $this->enseignantModel->remplacerRessources($code, $codesValides);
	}

	/*----------------------------------*/
	/* UTILITAIRES                      */
	/*----------------------------------*/
	public function photoValide(?UploadedFile $photo): bool
	{
		return $photo !== null && $photo->isValid() && ! $photo->hasMoved();
	}

	private function enregistrerPhoto(string $code, UploadedFile $photo): string
	{
		$dossier = FCPATH . self::DOSSIER_PHOTOS;
		if (! is_dir($dossier)) mkdir($dossier, 0775, true);

		$nomFichier = $code . '.' . $photo->guessExtension();
		$photo->move($dossier, $nomFichier, true);

		return self::DOSSIER_PHOTOS . '/' . $nomFichier;
	}
}