<?php

namespace App\Services;

use App\Models\EnseignantModel;
use App\Models\RessourceModel;
use CodeIgniter\HTTP\Files\UploadedFile;

class ProfilService
{
	/*----------------------------------*/
	/* ATTRIBUTS                        */
	/*----------------------------------*/
	public const MDP_PAR_DEFAUT = 'changeme123';
	private const DOSSIER_PHOTOS = 'assets/images/profil';

	private EnseignantModel $enseignantModel;
	private RessourceModel  $ressourceModel;

	public function __construct(?EnseignantModel $enseignantModel = null, ?RessourceModel $ressourceModel = null)
	{
		$this->enseignantModel = $enseignantModel ?? model(EnseignantModel::class);
		$this->ressourceModel  = $ressourceModel  ?? model(RessourceModel::class);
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
	// Renvoie le chemin de la nouvelle photo, ou null si aucune photo envoyée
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
	public function creerEnseignant(array $infos): bool
	{
		return $this->enseignantModel->creer([
			'code'       => $infos['username'],
			'nom'        => $infos['nom'],
			'prenom'     => $infos['prenom'],
			'email'      => $infos['email'],
			'fonction'   => 'ENS',
			'motdepasse' => password_hash(self::MDP_PAR_DEFAUT, PASSWORD_DEFAULT),
		]);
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