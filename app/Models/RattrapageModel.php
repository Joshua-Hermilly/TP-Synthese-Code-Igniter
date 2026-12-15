<?php

namespace App\Models;

use App\Enums\Etat;
use CodeIgniter\Model;
use DateTime;

class RattrapageModel extends Model
{
	/*----------------------------------*/
	/* ATTRIBUTS                        */
	/*----------------------------------*/
	protected $table            = 'rattrapage';
	protected $primaryKey       = 'id_rattrapage';
	protected $useAutoIncrement = true;
	protected $returnType       = 'array';
	protected $useTimestamps    = false;
	protected $allowedFields    = [ 'id_ds', 'code_enseignant', 'date_rattrapage', 'heure_debut', 'duree_minutes', 'salle', 'type_exam', 'etat', 'mail_envoye', 'date_creation'];
	protected array $casts      = [ 'mail_envoye' => '?boolean' ];

	/*----------------------------------*/
	/* ATTRIBUTS                        */
	/*----------------------------------*/
	public function getPagines(int $parPage, array $filtres = []): array
	{
		$rattrapages = $this->select('rattrapage.id_rattrapage,
								      rattrapage.id_ds,
								      rattrapage.date_rattrapage,
								      rattrapage.heure_debut,
								      rattrapage.duree_minutes,
								      rattrapage.salle,
								      rattrapage.type_exam,
								      rattrapage.etat,
								      ressource.code_ressource,
								      ressource.nom_ressource,
								      rattrapage.code_enseignant   AS enseignant_code,
								      enseignant.nom    AS enseignant_nom,
								      enseignant.prenom AS enseignant_prenom,
								      semestre.code     AS semestre_code,
								      ds.date_ds')
							->avecDetails()
							->appliquerFiltres($filtres)
							->orderBy('rattrapage.date_rattrapage', 'DESC')
							->paginate($parPage, 'default');

		foreach ($rattrapages as &$rattrapage)
		{
			$rattrapage['duree_formatee'] = $this->formaterDuree((int) $rattrapage['duree_minutes']);
		}

		return $rattrapages;
	}

	public function getAvecDetails(int $idRattrapage): ?array
	{
		$rattrapage = $this->select('rattrapage.*,
								     ds.date_ds,
								     ds.type_exam      AS ds_type_exam,
								     ressource.code_ressource,
								     ressource.nom_ressource,
								     rattrapage.code_enseignant   AS enseignant_code,
								     enseignant.nom    AS enseignant_nom,
								     enseignant.prenom AS enseignant_prenom,
								     enseignant.email  AS enseignant_email,
								     semestre.id_semestre,
								     semestre.code     AS semestre_code')
						   ->avecDetails()
						   ->where('rattrapage.id_rattrapage', $idRattrapage)
						   ->first();

		if ($rattrapage === null) return null;

		$rattrapage['duree_formatee'    ] = $this->formaterDuree((int) $rattrapage['duree_minutes']);
		$rattrapage['enseignant_complet'] = $rattrapage['enseignant_prenom'] . ' ' . $rattrapage['enseignant_nom'];

		return $rattrapage;
	}

	public function getByDs(int $idDs): array
	{
		return $this->where  ('id_ds', $idDs)
					->orderBy('date_rattrapage', 'ASC')
					->findAll();
	}

	public function aDejaRattrapage(DateTime $debut, DateTime $fin, string $salle, ?int $idRattrapageExclu = null): bool
	{
		$this->surCreneau($debut, $fin)
		     ->where('salle', $salle);

		if($idRattrapageExclu !== null)
		{
			$this->where('id_rattrapage !=', $idRattrapageExclu);
		}
		            
		return $this->countAllResults() > 0;
	}

	/* Élèves parmi $codesEtudiants déjà convoqués à un autre rattrapage qui chevauche le créneau */
	public function getElevesDejaConvoques(DateTime $debut, DateTime $fin, array $codesEtudiants, ?int $idRattrapageExclu = null): array
	{
		if ($codesEtudiants === []) return [];

		$this->select ('a.code_etudiant')
			 ->join   ('absence a', 'a.id_rattrapage = rattrapage.id_rattrapage')
			 ->surCreneau($debut, $fin)
			 ->whereIn('a.code_etudiant', $codesEtudiants);

		if ($idRattrapageExclu !== null)
		{
			$this->where('rattrapage.id_rattrapage !=', $idRattrapageExclu);
		}

		return array_unique(array_column($this->findAll(), 'code_etudiant'));
	}

	public function estEnseignentRattrapage(string $enseignantCode, int $idRattrapage) : bool
	{
		$rattrapageId = $this->select('id_rattrapage')
		                     ->where('id_rattrapage'  , $idRattrapage  )
					         ->where('code_enseignant', $enseignantCode)
							 ->countAllResults();
		return $rattrapageId > 0;
	}

	/*----------------------------------*/
	/* SET                              */
	/*----------------------------------*/
	public function creer(array $donnees): int|false
	{
		$id = $this->insert($this->versBooleen($donnees));

		if ($id === false) return false;

		return (int) $id;
	}

	public function modifier(int $idRattrapage, array $donnees): bool
	{
		return $this->update($idRattrapage, $this->versBooleen($donnees));
	}

	public function modifierEtat(int $idRattrapage, Etat $etat): bool
	{
		return $this->update($idRattrapage, ['etat' => $etat->value]);
	}

	public function marquerMailEnvoye(int $idRattrapage): bool
	{
		return $this->update($idRattrapage, ['mail_envoye' => true]);
	}

	public function majEtats(): void
	{
		$this->where('etat', Etat::PREVU->value)
			 ->where('date_rattrapage <', date('Y-m-d'))
			 ->set  ('etat', Etat::TERMINE->value)
			 ->update();
	}

	/*----------------------------------*/
	/* UTILITAIRES                      */
	/*----------------------------------*/
	/* Rattrapages non refusés dont l'horaire chevauche [$debut, $fin[ */
	private function surCreneau(DateTime $debut, DateTime $fin): static
	{
		return $this->where('rattrapage.etat !=', Etat::REFUSE->value)
					->where('(rattrapage.date_rattrapage + rattrapage.heure_debut) < '                                                    . $this->db->escape($fin  ->format('Y-m-d H:i')), null, false)
					->where('(rattrapage.date_rattrapage + rattrapage.heure_debut + rattrapage.duree_minutes * INTERVAL \'1 minute\') > ' . $this->db->escape($debut->format('Y-m-d H:i')), null, false);
	}

	private function avecDetails(): static
	{
		return $this->join('ds'        , 'ds.id_ds = rattrapage.id_ds')
					->join('ressource' , 'ressource.code_ressource = ds.code_ressource')
					->join('enseignant', 'enseignant.code = rattrapage.code_enseignant')
					->join('semestre'  , 'semestre.id_semestre = ds.id_semestre');
	}

	private function appliquerFiltres(array $filtres): static
	{
		if (! empty($filtres['keyword']))
		{
			$this->groupStart()
				 ->like  ('ressource.nom_ressource' , $filtres['keyword'])
				 ->orLike('ressource.code_ressource', $filtres['keyword'])
				 ->orLike('enseignant.nom'         , $filtres['keyword'])
				 ->orLike('enseignant.prenom'       , $filtres['keyword'])
				 ->groupEnd();
		}

		if (! empty($filtres['resource'  ])) $this->where('ds.code_ressource'            , $filtres['resource'  ]);
		if (! empty($filtres['semester'  ])) $this->where('semestre.code'                , $filtres['semester'  ]);
		if (! empty($filtres['teacher'   ])) $this->where('rattrapage.code_enseignant'   , $filtres['teacher'   ]);
		if (! empty($filtres['etat'      ])) $this->where('rattrapage.etat'              , $filtres['etat'      ]);
		if (! empty($filtres['date_debut'])) $this->where('rattrapage.date_rattrapage >=', $filtres['date_debut']);
		if (! empty($filtres['date_fin'  ])) $this->where('rattrapage.date_rattrapage <=', $filtres['date_fin'  ]);

		return $this;
	}

	private function formaterDuree(int $minutes): string
	{
		$heures = intdiv($minutes, 60);
		$reste  = $minutes % 60;

		return $heures . 'h' . sprintf('%02d', $reste);
	}

	private function versBooleen(array $donnees): array
	{
		if (array_key_exists('mail_envoye', $donnees))
		{
			$donnees['mail_envoye'] = (bool) $donnees['mail_envoye'];
		}

		return $donnees;
	}
}