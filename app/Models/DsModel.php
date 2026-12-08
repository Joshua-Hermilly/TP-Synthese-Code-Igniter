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
	protected $allowedFields    = ['id_semestre','coderessource','codeenseignant','date_ds','duree_minutes','type_exam','etat','commentaire'];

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
								 ressource.coderessource,
								 ressource.nomressource,
								 ds.codeenseignant AS enseignant_code,
								 personne.nom      AS enseignant_nom,
								 personne.prenom   AS enseignant_prenom,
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
						     ressource.coderessource,
						     ressource.nomressource,
						     ds.codeenseignant AS enseignant_code,
						     personne.nom      AS enseignant_nom,
						     personne.prenom   AS enseignant_prenom,
						     personne.email    AS enseignant_email,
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

	public function majEtatsByAbsences(): void
	{
		$this->db->query(
			"UPDATE ds SET etat = 'REFUSE'
			 WHERE etat <> 'REFUSE'
			   AND NOT EXISTS (SELECT 1 FROM absence a WHERE a.id_ds = ds.id_ds)"
		);
	}

	public function majEtatsByDate(): void
	{
		$this->where('etat', Etat::PREVU->value)
			 ->where('date_rattrapage <', date('Y-m-d'))
			 ->set  ('etat', Etat::TERMINE->value)
			 ->update();
	}

	public function modifierEtat(int $idRattrapage, Etat $etat): bool
	{
		return $this->update($idRattrapage, ['etat' => $etat->value]);
	}
	/*----------------------------------*/
	/* UTILITAIRES                      */
	/*----------------------------------*/
	private function avecDetails(): static
	{
		return $this->join('ressource', 'ressource.coderessource = ds.coderessource')
					->join('personne' , 'personne.code = ds.codeenseignant'         )
					->join('semestre' , 'semestre.id_semestre = ds.id_semestre'     );
	}

	private function appliquerFiltres(array $filtres): static
	{
		if (! empty($filtres['keyword']))
		{
			$this->groupStart()
				   ->like  ('ressource.nomressource' , $filtres['keyword'])
				   ->orLike('ressource.coderessource', $filtres['keyword'])
				   ->orLike('personne.nom'           , $filtres['keyword'])
				   ->orLike('personne.prenom'        , $filtres['keyword'])
				 ->groupEnd();
		}

		if (! empty($filtres['resource'  ])) $this->where('ds.coderessource' , $filtres['resource'  ]);
		if (! empty($filtres['semester'  ])) $this->where('semestre.code'    , $filtres['semester'  ]);
		if (! empty($filtres['teacher'   ])) $this->where('ds.codeenseignant', $filtres['teacher'   ]);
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