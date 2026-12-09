<?php

namespace App\Services;

use App\Enums\Etat;
use App\Enums\TypeExam;
use App\Models\AbsenceModel;
use App\Models\DsModel;
use App\Models\EnseignantModel;
use App\Models\EtudiantModel;
use App\Models\RattrapageModel;
use App\Models\RessourceModel;
use App\Models\SemestreModel;
use Config\Services;

class DsServices extends BaseService
{
	/*---------------------------------------------------*/
	/*                      ATTRIBUTS                    */
	/*---------------------------------------------------*/
	private const REGEX_HEURE     = '/^(?:[01]\d|2[0-3]):[0-5]\d$/';
	private const PAR_PAGE_DEFAUT = 10;

	private SemestreModel   $semestreModel;
	private RessourceModel  $ressourceModel;
	private EnseignantModel $enseignantModel;
	private DsModel         $dsModel;
	private EtudiantModel   $etudiantModel;
	private AbsenceModel    $absenceModel;
	private RattrapageModel $rattrapageModel;

	public function __construct(
		?SemestreModel   $semestreModel   = null,
		?RessourceModel  $ressourceModel  = null,
		?EnseignantModel $enseignantModel = null,
		?DsModel         $dsModel         = null,
		?EtudiantModel   $etudiantModel   = null,
		?AbsenceModel    $absenceModel    = null,
		?RattrapageModel $rattrapageModel = null ) 
	{
		parent::__construct();

		$this->semestreModel   = $semestreModel   ?? model(  SemestreModel::class);
		$this->ressourceModel  = $ressourceModel  ?? model( RessourceModel::class);
		$this->enseignantModel = $enseignantModel ?? model(EnseignantModel::class);
		$this->dsModel         = $dsModel         ?? model        (DsModel::class);
		$this->etudiantModel   = $etudiantModel   ?? model(  EtudiantModel::class);
		$this->absenceModel    = $absenceModel    ?? model(   AbsenceModel::class);
		$this->rattrapageModel = $rattrapageModel ?? model(RattrapageModel::class);
	}

	/*---------------------------------------------------*/
	/*                     ACCESSEURS                    */
	/*---------------------------------------------------*/

	public function pagination(array $get): array
	{
		return [
			max((int) ($get['perPage'] ?? self::PAR_PAGE_DEFAUT), 1),
			(string) ($get['keyword'] ?? ''),
		];
	}

	public function filtres(array $get): array
	{
		$filtres = [];
		foreach (['keyword', 'resource', 'semester', 'teacher', 'date_debut', 'date_fin'] as $cle)
		{
			$filtres[$cle] = (string) ($get[$cle] ?? '');
		}

		return $filtres;
	}

	public function fonctionEnseignant(string $code): ?string
	{
		return $this->enseignantModel->getFonction($code);
	}

	public function getDs(int $idDs): ?array
	{
		return $this->dsModel->getAvecDetails($idDs);
	}

	public function dsExiste(int $idDs): bool
	{
		return $this->dsModel->find($idDs) !== null;
	}

	public function liste(int $parPage, array $filtres): array
	{
		$this->rattrapageModel->majEtats();
		$this->dsModel->majEtatsParDate();

		$dsList = $this->dsModel->getPagines($parPage, $filtres);

		return [
			'dsList'  => $dsList,
			'pager'   => $this->dsModel->pager,
			'filters' => $filtres,
		] + $this->getSelects();
	}

	public function detail(array $ds, int $parPage, string $motCle): array
	{
		$etudiants = $this->etudiantModel->getAbsentsDuDs((int) $ds['id_ds'], $parPage, $motCle);

		return [
			'ds'       => $ds,
			'students' => $etudiants,
			'pager'    => $this->etudiantModel->pager,
			'keyword'  => $motCle,
		];
	}

	public function formulaireAjout(?string $semestre, int $parPage, string $motCle): array
	{
		$semestres = $this->semestreModel->getPourSelect();
		$semestre  = $semestre ?: (array_key_first($semestres) ?? '');

		$ressources = $this->ressourceModel->getParSemestrePourSelect($semestre);
		$ressource  = array_key_first($ressources) ?? '';

		$enseignants = $this->enseignantModel->getByRessourceSelect($ressource);
		$types       = TypeExam::pourSelect();
		$etudiants   = $this->etudiantModel->getEtudiantsDuSemestrePagines($semestre, $parPage, $motCle);

		return [
			'semesters' => $semestres,
			'resources' => $ressources,
			'teachers'  => $enseignants,
			'types'     => $types,
			'keyword'   => $motCle,
			'students'  => $etudiants,
			'pager'     => $this->etudiantModel->pager,
			'semester'  => [$semestre],
			'resource'  => [$ressource],
			'teacher'   => [array_key_first($enseignants) ?? ''],
			'type'      => [array_key_first($types) ?? ''],
		];
	}

	public function formulaireModification(array $ds, int $parPage, string $motCle): array
	{
		$etudiants = $this->etudiantModel->getEtudiantsDuSemestreAvecAbsencePagines( $ds['semestre_code'], (int) $ds['id_ds'], $parPage, $motCle);

		return [
			'ds'       => $ds,
			'students' => $etudiants,
			'pager'    => $this->etudiantModel->pager,
			'keyword'  => $motCle,
			'types'    => TypeExam::pourSelect(),
		];
	}

	/*---------------------------------------------------*/
	/*                     VALIDATION                    */
	/*---------------------------------------------------*/

	public function reglesAjout(): array
	{
		return [
			'semester' => 'required|in_list[' . implode(',', $this->semestreModel  ->getCodes()) . ']',
			'resource' => 'required|in_list[' . implode(',', $this->ressourceModel ->getCodes()) . ']',
			'teacher'  => 'required|in_list[' . implode(',', $this->enseignantModel->getCodes()) . ']',
		] + $this->reglesModification();
	}

	public function reglesModification(): array
	{
		return [
			'date'     => 'required|valid_date',
			'type'     => 'required|in_list[' . TypeExam::pourInList() . ']',
			'duration' => 'required|regex_match[' . self::REGEX_HEURE . ']',
		];
	}

	/*------------------------------------------------------*/
	/*                     MODIFICATEUR                     */
	/*------------------------------------------------------*/
	
	public function creer(array $post): int|false
	{
		$dureeMinutes = $this->enMinutes($post['duration']);

		$idDs = $this->dsModel->creer([
			'id_semestre'     => $this->semestreModel->getIdParCode($post['semester']),
			'date_ds'         => $post['date'],
			'duree_minutes'   => $dureeMinutes,
			'type_exam'       => $post['type'],
			'code_ressource'  => $post['resource'],
			'code_enseignant' => $post['teacher'],
			'etat'            => Etat::EN_ATTENTE->value,
		]);

		if ($idDs === false) return false;

		$absents    = $this->enregistrerAbsences($idDs, $post);
		$enseignant = $this->enseignantModel->find($post['teacher']);

		if ($enseignant !== null)
		{
			$this->envoyerMail($enseignant['email'], 'Nouveau DS Ajouté', $this->messageDs(
				$enseignant['prenom'],
				'Un nouveau DS a été ajouté avec succès.',
				"Détails de l'examen :",
				[
					'Date'      => $post['date'],
					'Ressource' => $post['resource'],
					'Type'      => TypeExam::from($post['type'])->libelle(),
					'Durée'     => $dureeMinutes . ' minutes',
				],
				$idDs,
				$absents
			));
		}

		return $idDs;
	}

	public function modifier(array $ds, array $post): bool
	{
		$idDs         = (int) $ds['id_ds'];
		$dureeMinutes = $this->enMinutes($post['duration']);

		$ok = $this->dsModel->modifier($idDs, [	'date_ds' => $post['date'], 'duree_minutes' => $dureeMinutes, 'type_exam' => $post['type'] ]);

		if (! $ok)
		{
			return false;
		}

		$absents = $this->enregistrerAbsences($idDs, $post);

		$this->envoyerMail($ds['enseignant_email'] ?? null, 'DS Modifié', $this->messageDs( $ds['enseignant_prenom'], 'Le DS prévu le ' . $ds['date_ds'] . ' a été modifié.', "Nouveaux détails de l'examen :", [ 'Date'  => $post['date'], 'Type'  => TypeExam::from($post['type'])->libelle(), 'Durée' => $dureeMinutes . ' minutes', ], $idDs, $absents));

		return true;
	}

	public function refuserRattrapage(int $idDs): bool
	{
		return $this->dsModel->modifierEtat($idDs, Etat::REFUSE);
	}

	/*------------------------------------------------*/
	/*                      AJAX                      */
	/*------------------------------------------------*/

	public function ressourcesPourAjax(string $codeSemestre): array
	{
		return $this->ressourceModel->getParSemestrePourAjax($codeSemestre);
	}

	public function enseignantsParRessource(string $codeRessource): array
	{
		return array_map(
			static fn (array $enseignant): array => [
				'code'     => $enseignant['code'],
				'fullname' => $enseignant['nom_complet'],
			],
			$this->enseignantModel->getByRessource($codeRessource)
		);
	}

	public function etudiantsPourAjax(string $codeSemestre, string $motCle): array
	{
		return $this->etudiantModel->getEtudiantsDuSemestrePourAjax($codeSemestre, $motCle);
	}

	/*-------------------------------------------------------*/
	/*                      UTILITAIRES                      */
	/*-------------------------------------------------------*/

	private function enregistrerAbsences(int $idDs, array $post): array
	{
		$absents   = array_keys((array) ($post['absent'  ] ?? []));
		$justifies = array_keys((array) ($post['justifie'] ?? []));

		$this->absenceModel->remplacerPourDs($idDs, $absents, $justifies);
		$this->dsModel->recalculerEtat($idDs);

		return $absents;
	}

	private function messageDs(string $prenom, string $intro, string $titre, array $details, int $idDs, array $absents): string
	{
		$lignes = '';
		foreach ($details as $libelle => $valeur)
		{
			$lignes .= esc($libelle) . ' : ' . esc((string) $valeur) . '<br>';
		}

		$participants = '';
		foreach ($this->etudiantModel->getNomsComplets($absents) as $nomComplet)
		{
			$participants .= '<p> - ' . esc($nomComplet) . '</p>';
		}

		return '<p>Bonjour ' . esc($prenom) . ',</p>'
			. '<p>' . esc($intro) . '</p>'
			. '<p><b>' . esc($titre) . '</b><br>' . $lignes . '<br>'
			. 'Lien vers le DS : <a href="' . base_url('ds/detail/' . $idDs) . '">Cliquez ici</a></p>'
			. '<p>Les participants aux rattrapages sont :</p>'
			. ($participants !== '' ? $participants : '<p>Aucun.</p>')
			. "<p>Cordialement,<br>L'équipe MySGRDS</p>";
	}

	private function envoyerMail(?string $destinataire, string $sujet, string $message): bool
	{
		if ($destinataire === null || $destinataire === '') return false;

		$email = Services::email(null, false);
		$email->setTo($destinataire);
		$email->setSubject($sujet);
		$email->setMessage($message);

		if ($email->send()) return true;

		log_message('error', 'Échec de l\'envoi du mail à {to} : {debug}', [
			'to'    => $destinataire,
			'debug' => $email->printDebugger(['headers']),
		]);

		return false;
	}
}