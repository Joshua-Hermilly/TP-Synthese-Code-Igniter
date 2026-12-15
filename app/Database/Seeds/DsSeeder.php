<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DsSeeder extends Seeder
{
	public function run()
	{
		$idsSemestres = $this->getIdsSemestres();

		$ds = [
			[
				'id_semestre'    => $idsSemestres['S1'],
				'date_ds'        => '2025-10-15',
				'duree_minutes'  => 120,
				'type_exam'      => 'PAPIER',
				'code_ressource' => 'R1.01',
				'code_enseignant'=> 'lp000001',
				'etat'           => 'EN ATTENTE',
			],
			[
				'id_semestre'    => $idsSemestres['S1'],
				'date_ds'        => '2025-10-20',
				'duree_minutes'  => 90,
				'type_exam'      => 'ORAL',
				'code_ressource' => 'R1.02',
				'code_enseignant'=> 'bh000002',
				'etat'           => 'EN ATTENTE',
			],
			[
				'id_semestre'    => $idsSemestres['S1'],
				'date_ds'        => '2026-01-10',
				'duree_minutes'  => 180,
				'type_exam'      => 'PAPIER',
				'code_ressource' => 'R1.03',
				'code_enseignant'=> 'za000003',
				'etat'           => 'EN ATTENTE',
			],
			[
				'id_semestre'    => $idsSemestres['S1'],
				'date_ds'        => '2026-01-15',
				'duree_minutes'  => 60,
				'type_exam'      => 'ORAL',
				'code_ressource' => 'R1.04',
				'code_enseignant'=> 'bj000004',
				'etat'           => 'EN ATTENTE',
			],
			[
				'id_semestre'    => $idsSemestres['S1'],
				'date_ds'        => '2026-05-05',
				'duree_minutes'  => 150,
				'type_exam'      => 'PAPIER',
				'code_ressource' => 'R1.05',
				'code_enseignant'=> 'lb000005',
				'etat'           => 'EN ATTENTE',
			],
			[
				'id_semestre'    => $idsSemestres['S1'],
				'date_ds'        => '2026-05-10',
				'duree_minutes'  => 120,
				'type_exam'      => 'ORAL',
				'code_ressource' => 'R1.06',
				'code_enseignant'=> 'gq000006',
				'etat'           => 'EN ATTENTE',
			],
			[
				'id_semestre'    => $idsSemestres['S1'],
				'date_ds'        => '2026-12-16',
				'duree_minutes'  => 120,
				'type_exam'      => 'PAPIER',
				'code_ressource' => 'R1.01',
				'code_enseignant'=> 'lp000001',
				'etat'           => 'EN ATTENTE',
			],
		];

		$this->db->table('ds')->insertBatch($ds);
	}

	/*----------------------------------*/
	/* UTILITAIRES                      */
	/*----------------------------------*/
	private function getIdsSemestres(): array
	{
		$semestres = $this->db->table('semestre')->select('id_semestre, code')->get()->getResultArray();

		return array_column($semestres, 'id_semestre', 'code');
	}
}
