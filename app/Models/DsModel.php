<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Enums\Etat;

class DsModel extends Model
{
	/*----------------------------------*/
	/* ATTRIBUTS                        */
	/*----------------------------------*/
	protected $table            = 'ds';
	protected $primaryKey       = 'id_ds';
	protected $useAutoIncrement = true;
	protected $returnType       = 'array';
	protected $useTimestamps    = false;
	protected $allowedFields    = ['id_semestre','code_ressource','code_enseignant','date_ds','duree_minutes','type_exam','etat'];

	/*----------------------------------*/
	/* DS ( GET )                       */
	/*----------------------------------*/

	public function getPagines(int $parPage, array $filtres = []): array
	{
		$lignes = $this->select('ds.id_ds,
								 ds.date_ds,
								 ds.duree_minutes,
								 ds.type_exam,
								 ds.etat,
								 ressource.code_ressource,
								 ressource.nom_ressource,
								 ds.code_enseignant AS enseignant_code,
								 enseignant.nom    AS enseignant_nom,
								 enseignant.prenom AS enseignant_prenom,
								 semestre.code     AS semestre_code,
								 (SELECT COUNT(*) FROM absence WHERE absence.id_ds = ds.id_ds) AS nb_absences', 
								 false)
					   ->avecDetails()
					   ->appliquerFiltres($filtres)
					   ->orderBy('ds.date_ds', 'DESC')
					   ->paginate($parPage, 'default');

		foreach ($lignes as &$ligne) 
		{
			$ligne['duree_formatee'] = $this->formaterDuree((int) $ligne['duree_minutes']);
		}

		return $lignes;
	}

	public function getAvecDetails(int $idDs): ?array
	{
		$ds = $this->select('ds.id_ds,
						     ds.date_ds,
						     ds.duree_minutes,
						     ds.type_exam,
						     ds.etat,
						     ressource.code_ressource,
						     ressource.nom_ressource,
						     ds.code_enseignant AS enseignant_code,
						     enseignant.nom    AS enseignant_nom,
						     enseignant.prenom AS enseignant_prenom,
						     enseignant.email  AS enseignant_email,
						     semestre.id_semestre,
						     semestre.code     AS semestre_code,
						     EXISTS (SELECT 1 FROM rattrapage r WHERE r.id_ds = ds.id_ds) AS a_rattrapage', false)
				   ->avecDetails()
				   ->where('ds.id_ds', $idDs)
				   ->first();

		if ($ds === null) return null;

		$ds['duree_formatee'    ] = $this->formaterDuree((int) $ds['duree_minutes']);
		$ds['enseignant_complet'] = $ds['enseignant_prenom'] . ' ' . $ds['enseignant_nom'];

		return $ds;
	}

	public function estEnseignentDs(string $enseignantCode, int $idDs) : bool
	{
		$rattrapageId = $this->select('id_ds')
		                     ->where('id_ds'          , $idDs          )
					         ->where('code_enseignant', $enseignantCode)
							 ->countAllResults();
		return $rattrapageId > 0;
	}

	/*----------------------------------*/
	/* SET                              */
	/*----------------------------------*/
	public function creer(array $donnees): int|false
	{
		$id = $this->insert($donnees);

		return $id === false ? false : (int) $id;
	}

	public function modifier(int $idDs, array $donnees): bool
	{
		return $this->update($idDs, $donnees);
	}

	public function modifierEtat(int $idDs, Etat $etat): bool
	{
		return $this->update($idDs, ['etat' => $etat->value]);
	}

	// À appeler après chaque modification des absences ou des rattrapages de ce DS
	public function recalculerEtat(int $idDs): bool
	{
		$ds = $this->find($idDs);
		if ($ds === null) return false;

		$nbAbsents = model(AbsenceModel::class)->compterParDs($idDs);

		// Refus du DE : on ne touche pas à sa décision
		if ($ds['etat'] === Etat::REFUSE->value && $nbAbsents > 0) return true;

		// Rattrapages non annulés de ce DS
		$rattrapages = $this->db->table('rattrapage')
								->where('id_ds', $idDs)
								->where('etat !=', Etat::REFUSE->value)
								->get()
								->getResultArray();

		if ($nbAbsents === 0)
		{
			$etat = Etat::REFUSE;
		}
		elseif (empty($rattrapages))
		{
			$etat = Etat::EN_ATTENTE;
		}
		else
		{
			$etat = Etat::TERMINE;
			foreach ($rattrapages as $rattrapage)
			{
				if ($rattrapage['date_rattrapage'] >= date('Y-m-d')) $etat = Etat::PREVU;
			}
		}

		return $this->modifierEtat($idDs, $etat);
	}

	public function majEtats(): void
	{
		$this->db->query(
			"UPDATE ds SET etat = CASE WHEN EXISTS (SELECT 1 FROM rattrapage r
			                                        WHERE r.id_ds = ds.id_ds
			                                          AND r.etat <> ?
			                                          AND r.date_rattrapage >= CURRENT_DATE)
			                           THEN ?::etat
			                           ELSE ?::etat
			                      END
			 WHERE etat <> ?
			   AND EXISTS (SELECT 1 FROM rattrapage r
			               WHERE r.id_ds = ds.id_ds
			                 AND r.etat <> ?)",
			[Etat::REFUSE->value, Etat::PREVU->value, Etat::TERMINE->value, Etat::REFUSE->value, Etat::REFUSE->value]
		);
	}
	
	/*----------------------------------*/
	/* UTILITAIRES                      */
	/*----------------------------------*/
	private function avecDetails(): static
	{
		return $this->join('ressource', 'ressource.code_ressource = ds.code_ressource')
					->join('enseignant', 'enseignant.code = ds.code_enseignant'       )
					->join('semestre' , 'semestre.id_semestre = ds.id_semestre'     );
	}

	private function appliquerFiltres(array $filtres): static
	{
		if (! empty($filtres['keyword']))
		{
			$this->groupStart()
				   ->like  ('ressource.nom_ressource' , $filtres['keyword'])
				   ->orLike('ressource.code_ressource', $filtres['keyword'])
				   ->orLike('enseignant.nom'         , $filtres['keyword'])
				   ->orLike('enseignant.prenom'      , $filtres['keyword'])
				 ->groupEnd();
		}

		if (! empty($filtres['resource'  ])) $this->where('ds.code_ressource' , $filtres['resource'  ]);
		if (! empty($filtres['semester'  ])) $this->where('semestre.code'    , $filtres['semester'  ]);
		if (! empty($filtres['teacher'   ])) $this->where('ds.code_enseignant', $filtres['teacher'   ]);
		if (! empty($filtres['etat'      ])) $this->where('ds.etat'          , $filtres['etat'      ]);
		if (! empty($filtres['date_debut'])) $this->where('ds.date_ds >='    , $filtres['date_debut']);
		if (! empty($filtres['date_fin'  ])) $this->where('ds.date_ds <='    , $filtres['date_fin'  ]);

		return $this;
	}

	private function formaterDuree(int $minutes): string
	{
		return sprintf('%02d:%02d', intdiv($minutes, 60), $minutes % 60);
	}
}