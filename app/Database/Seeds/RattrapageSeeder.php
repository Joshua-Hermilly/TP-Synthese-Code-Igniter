<?php

namespace App\Database\Seeds;

use App\Models\DsModel;
use App\Models\RattrapageModel;
use CodeIgniter\Database\Seeder;

/**
 * Rattrapages de test : les absents justifiés du DS y sont convoqués.
 */
class RattrapageSeeder extends Seeder
{
	public function run()
	{
		$idsDs = $this->getIdsDs();

		$rattrapages = [
			[
				'id_ds'          => $idsDs[1],
				'code_enseignant'=> 'lp000001',
				'date_rattrapage'=> '2025-11-01',
				'duree_minutes'  => 120,
				'heure_debut'    => '09:00:00',
				'etat'           => 'PREVU',
				'mail_envoye'    => false,
				'salle'          => 'S101',
				'type_exam'      => 'PAPIER',
			],
			[
				'id_ds'          => $idsDs[2],
				'code_enseignant'=> 'bh000002',
				'date_rattrapage'=> '2025-11-05',
				'duree_minutes'  => 90,
				'heure_debut'    => '14:00:00',
				'etat'           => 'PREVU',
				'mail_envoye'    => false,
				'salle'          => 'S102',
				'type_exam'      => 'ORAL',
			],
			[
				'id_ds'          => $idsDs[3],
				'code_enseignant'=> 'za000003',
				'date_rattrapage'=> '2026-01-25',
				'duree_minutes'  => 180,
				'heure_debut'    => '10:00:00',
				'etat'           => 'PREVU',
				'mail_envoye'    => false,
				'salle'          => 'S103',
				'type_exam'      => 'PAPIER',
			],
			[
				'id_ds'          => $idsDs[4],
				'code_enseignant'=> 'bj000004',
				'date_rattrapage'=> '2026-01-30',
				'duree_minutes'  => 60,
				'heure_debut'    => '13:30:00',
				'etat'           => 'PREVU',
				'mail_envoye'    => false,
				'salle'          => 'S104',
				'type_exam'      => 'ORAL',
			],
			[
				'id_ds'          => $idsDs[5],
				'code_enseignant'=> 'lb000005',
				'date_rattrapage'=> '2026-05-20',
				'duree_minutes'  => 150,
				'heure_debut'    => '09:00:00',
				'etat'           => 'PREVU',
				'mail_envoye'    => false,
				'salle'          => 'S105',
				'type_exam'      => 'PAPIER',
			],
			[
				'id_ds'          => $idsDs[6],
				'code_enseignant'=> 'gq000006',
				'date_rattrapage'=> '2026-05-25',
				'duree_minutes'  => 120,
				'heure_debut'    => '11:00:00',
				'etat'           => 'PREVU',
				'mail_envoye'    => false,
				'salle'          => 'S106',
				'type_exam'      => 'ORAL',
			],
		];

		foreach ($rattrapages as $rattrapage)
		{
			$this->db->table('rattrapage')->insert($rattrapage);
			$idRattrapage = $this->db->insertID();

			$this->db->table('absence')
			         ->where('id_ds'            , $rattrapage['id_ds'])
			         ->where('absence_justifiee', true)
			         ->update(['id_rattrapage' => $idRattrapage]);
		}

		/* États cohérents avec les dates : rattrapages passés -> TERMINE, puis état des DS */
		model(RattrapageModel::class)->majEtats();
		model(DsModel::class)->majEtatsParDate();
	}

	/*----------------------------------*/
	/* UTILITAIRES                      */
	/*----------------------------------*/
	// Les DS de test sont désignés par leur rang (1 = premier DS inséré)
	private function getIdsDs(): array
	{
		$ds  = $this->db->table('ds')->select('id_ds')->orderBy('id_ds', 'ASC')->get()->getResultArray();
		$ids = [];

		foreach ($ds as $i => $ligne)
		{
			$ids[$i + 1] = (int) $ligne['id_ds'];
		}

		return $ids;
	}
}
