<?php

namespace App\Services;

use App\Models\EnseignantModel;
use App\Models\RessourceModel;
use App\Models\SemestreModel;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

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

	public function getSemestres(): array
	{
		return model(SemestreModel::class)->getPourSelect();
	}

	public function getRessourcesDuSemestre(string $codeSemestre): array
	{
		return $this->ressourceModel->getParSemestre($codeSemestre);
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
		return service('notifier')->notifierInvitation(
			$infos,
			site_url('reinitialiser/' . $jeton),
			self::DUREE_INVITATION_H
		);
	}

	/*----------------------------------*/
	/* RESSOURCES                       */
	/*----------------------------------*/
	public function remplacerRessources(string $code, array $codesRessources): bool
	{
		$codesValides = array_intersect($codesRessources, $this->ressourceModel->getCodes());

		return $this->enseignantModel->remplacerRessources($code, $codesValides);
	}

	public function remplacerRessourcesDuSemestre(string $code, string $codeSemestre, array $codesRessources): bool
	{
		if (! \array_key_exists($codeSemestre, $this->getSemestres()))
		{
			return false;
		}

		$codesSemestre = array_column($this->getRessourcesDuSemestre($codeSemestre), 'code_ressource');
		$codesAutres   = array_diff($this->getCodesRessources($code), $codesSemestre);
		$codesChoisis  = array_intersect($codesRessources, $codesSemestre);

		return $this->remplacerRessources($code, array_merge($codesAutres, $codesChoisis));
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