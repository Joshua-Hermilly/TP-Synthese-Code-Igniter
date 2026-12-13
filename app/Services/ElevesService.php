<?php

namespace App\Services;

use App\Models\EtudiantModel;
use App\Models\SemestreModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Files\File;
use CodeIgniter\Pager\Pager;
use SplFileObject;

class ElevesService extends BaseService
{
	/*----------------------------------*/
	/* ATTRIBUT                         */
	/*----------------------------------*/
	private EtudiantModel $etudiantModel;
	private const SEPARATEUR     = ';';
	private const CLEES_COLONNES =
	[
		'code'     => 0,
		'prenom'   => 1,
		'nom'      => 2,
		'semestre' => 3,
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
	/* GET                              */
	/*----------------------------------*/
	public function getPagines(int $parPage, array $filtres = []): array
	{
		return $this->etudiantModel->getPagines($parPage, $filtres);
	}

	public function getPager(): Pager
	{
		return $this->etudiantModel->pager;
	}

	public function getSemestres(): array
	{
		return model(SemestreModel::class)->getPourSelectParId();
	}

	public function getEtudiant(string $code): ?array
	{
		return $this->etudiantModel->find($code);
	}

	public function getDependances(string $code): array
	{
		return $this->etudiantModel->compterDependances($code);
	}
	
	/*----------------------------------*/
	/* SET                              */
	/*----------------------------------*/
	public function modifier(string $code, array $donnees): bool
	{
		return $this->etudiantModel->modifier($code, $donnees);
	}

	public function supprimer(string $code): bool
	{
		return $this->etudiantModel->supprimer($code);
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

		$donnees = array_slice($lignes['donnees'], 1, null, true);
		foreach ($donnees as $ligne)
		{
			if (! $this->ligneVide($ligne)) $resultat['total']++;
		}

		return $this->importerLignes($donnees, $resultat);
	}

	private function importerLignes(array $lignes, array $resultat): array
	{
		$emailsExistants = $this->etudiantModel->getEmails();

		foreach ($lignes as $index => $ligne)
		{
			if ($this->ligneVide($ligne)) continue;

			$code     = $this->getCol($ligne, 'code'    ) ?? '';
			$prenom   = $this->getCol($ligne, 'prenom'  ) ?? '';
			$nom      = $this->getCol($ligne, 'nom'     ) ?? '';
			$semestre = $this->getCol($ligne, 'semestre') ?? '';
			$email    = $this->creerMail($prenom, $nom);

			if ($email === '@etu.univ-lehavre.fr') $email = null;
			$donnees = [
				'code_etudiant' => $code   !== '' ? $code   : null,
				'prenom'        => $prenom !== '' ? $prenom : null,
				'nom'           => $nom    !== '' ? $nom    : null,
				'email'         => $email,
				'id_semestre'   => $semestre !== '' ? (int) $semestre : null,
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
		$fichier = new File($chemin);
		if (! $fichier->isFile() || ! $fichier->isReadable())
		{
			return ['erreur' => 'Le fichier est introuvable ou illisible.', 'donnees' => []];
		}

		$csv = $fichier->openFile('r');
		$csv->setFlags(SplFileObject::READ_CSV);
		$csv->setCsvControl(self::SEPARATEUR, '"', '');

		$donnees = [];
		foreach ($csv as $ligne)
		{
			$donnees[] = $ligne;
		}

		foreach ($donnees as $ligne)
		{
			if (! $this->ligneVide($ligne))
			{
				return ['erreur' => null, 'donnees' => $donnees];
			}
		}

		return ['erreur' => 'Le fichier est vide.', 'donnees' => []];
	}

	private function ligneVide(array $champs): bool
	{
		return trim(implode('', $champs)) === '';
	}

	private function getCol(array $ligne, string $cle): ?string
	{
		$valeur = $ligne[self::CLEES_COLONNES[$cle]] ?? null;

		return $valeur !== null && trim((string) $valeur) !== '' ? trim((string) $valeur) : null;
	}

	/*----------------------------------*/
	/* INSERTION                        */
	/*----------------------------------*/
	public function inserer(array $donnees): ?string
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
		if (str_contains($message, 'duplicate key') && str_contains($message, 'pk_etudiant'))		
		{
			return 'doublon';
		}

		if (str_contains($message, 'id_semestre') && str_contains($message, 'foreign key'))
		{
			return 'semestre inconnu.';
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

	private function creerMail(string $prenom, string $nom) : string
	{
		$prenomStr = str_replace(' ', '-', strtolower(trim($prenom)));
		$nomStr    = str_replace(' ', '-', strtolower(trim($nom   )));
		return $prenom . $nom . '@etu.univ-lehavre.fr';
	}
}