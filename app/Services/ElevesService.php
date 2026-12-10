<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Reader\Exception as ExceptionLecture;
use App\Models\EtudiantModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ElevesService extends BaseService
{
	/*----------------------------------*/
	/* ATTRIBUT                         */
	/*----------------------------------*/
	private EtudiantModel $etudiantModel;
	private const CLEES_COLONNES =
	[
		'code'   => 0,
		'prenom' => 1,
		'nom'    => 2,
	];
	
	/*----------------------------------*/
	/* CONSTRUCTEUR                     */
	/*----------------------------------*/
	public function __construct()
	{
		parent::__construct();

		$this->etudiantModel = new EtudiantModel();
	}

	/*----------------------------------*/
	/* IMPORT                           */
	/*----------------------------------*/
	public function importerCSV(string $chemin): array
	{
		$resultat = ['erreur' => null, 'total' => 0, 'ajoutes' => 0, 'doublons' => 0, 'sansEmail' => 0, 'invalides' => []];
		$lignes   = $this->lireCSV($chemin);

		if ($lignes['erreur'] !== null)
		{
			$resultat['erreur'] = $lignes['erreur'];

			return $resultat;
		}

		$donnees           = array_slice($lignes['donnees'], 1, null, true);
		$resultat['total'] = count(array_filter($donnees, fn ($ligne) => ! $this->ligneVide($ligne)));

		return $this->importerLignes($donnees, $resultat);
	}

	private function importerLignes(array $lignes, array $resultat): array
	{
		$emailsExistants = $this->etudiantModel->getEmails();

		foreach ($lignes as $index => $ligne)
		{
			if ($this->ligneVide($ligne))
			{
				continue;
			}

			$code   = $this->getCol($ligne, 'code'  ) ?? '';
			$prenom = $this->getCol($ligne, 'prenom') ?? '';
			$nom    = $this->getCol($ligne, 'nom'   ) ?? '';
			$email  = $this->genererEmail($prenom, $nom);

			if ($email !== null && (in_array($email, $emailsExistants, true) || mb_strlen($email) > 100))
			{
				$email = null;
			}

			$donnees = [
				'code_etudiant' => $code   !== '' ? $code   : null,
				'prenom'        => $prenom !== '' ? $prenom : null,
				'nom'           => $nom    !== '' ? $nom    : null,
				'email'         => $email,
			];

			$raison = $this->inserer($donnees);
			if ($raison === null)
			{
				$resultat['ajoutes']++;

				if ($email !== null) $emailsExistants[] = $email;
				else                 $resultat['sansEmail']++;

				continue;
			}

			if ($raison === 'doublon')
			{
				$resultat['doublons']++;

				continue;
			}

			$resultat['invalides'][] = ['ligne' => $index + 1, 'raison' => $raison];
		}

		return $resultat;
	}

	/*----------------------------------*/
	/* LECTURE                          */
	/*----------------------------------*/
	private function lireCSV(string $chemin): array
	{
		try
		{
			$spreadsheet = IOFactory::load($chemin);
		}
		catch (ExceptionLecture)
		{
			return ['erreur' => 'Le fichier est introuvable ou illisible.', 'donnees' => []];
		}

		$donnees = $spreadsheet->getActiveSheet()->toArray(false, true);
		if (array_filter($donnees, fn ($ligne) => ! $this->ligneVide($ligne)) === [])
		{
			return ['erreur' => 'Le fichier est vide.', 'donnees' => []];
		}

		return ['erreur' => null, 'donnees' => $donnees];
	}

	private function ligneVide(array $champs): bool
	{
		return ! array_filter($champs, static fn ($champ) => trim((string) $champ) !== '');
	}

	private function getCol(array $ligne, string $cle): ?string
	{
		$valeur = $ligne[self::CLEES_COLONNES[$cle]] ?? null;

		return $valeur !== null && trim((string) $valeur) !== '' ? trim((string) $valeur) : null;
	}

	/*----------------------------------*/
	/* INSERTION                        */
	/*----------------------------------*/
	private function inserer(array $donnees): ?string
	{
		try
		{
			return $this->etudiantModel->ajouter($donnees) ? null : 'erreur lors de l\'insertion en base';
		}
		catch (DatabaseException $exception)
		{
			return $this->traduireErreur($exception->getMessage(), $donnees);
		}
	}

	private function traduireErreur(string $message, array $donnees): string
	{
		if (str_contains($message, 'duplicate key') && str_contains($message, '_pkey'))
		{
			return 'doublon';
		}

		if (preg_match('/null value in column "(\w+)"/', $message, $trouve))
		{
			return match ($trouve[1])
			{
				'code_etudiant' => 'identifiant vide.',
				'prenom'        => 'prénom vide.',
				'nom'           => 'nom vide.',
				default         => 'erreur lors de l\'insertion en base',
			};
		}

		return 'erreur lors de l\'insertion en base';
	}

	private function genererEmail(string $prenom, string $nom): ?string
	{
		$local = iconv('UTF-8', 'ASCII//TRANSLIT', mb_strtolower($prenom . '.' . $nom)) ?: '';
		$local = preg_replace('/[^a-z0-9._-]+/', '', $local) ?: '';

		return trim($local, '.') === '' ? null : $local . '@univ-lehavre.fr';
	}
}
