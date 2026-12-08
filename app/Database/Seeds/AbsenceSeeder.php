<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AbsenceSeeder extends Seeder
{
	public function run()
	{
		$idsDs = $this->getIdsDs();

		$absences = [
			[
				'code_etudiant'     => 'ma000001',
				'id_ds'             => $idsDs[1],
				'absence_justifiee' => false,
			],
			[
				'code_etudiant'     => 'db000002',
				'id_ds'             => $idsDs[1],
				'absence_justifiee' => true,
			],
			[
				'code_etudiant'     => 'cc000003',
				'id_ds'             => $idsDs[2],
				'absence_justifiee' => false,
			],
			[
				'code_etudiant'     => 'rs000004',
				'id_ds'             => $idsDs[2],
				'absence_justifiee' => false,
			],
			[
				'code_etudiant'     => 'ee000005',
				'id_ds'             => $idsDs[3],
				'absence_justifiee' => true,
			],
			[
				'code_etudiant'     => 'tg000006',
				'id_ds'             => $idsDs[3],
				'absence_justifiee' => false,
			],
			[
				'code_etudiant'     => 'ms000007',
				'id_ds'             => $idsDs[4],
				'absence_justifiee' => false,
			],
			[
				'code_etudiant'     => 'ph000008',
				'id_ds'             => $idsDs[4],
				'absence_justifiee' => true,
			],
			[
				'code_etudiant'     => 'li000009',
				'id_ds'             => $idsDs[5],
				'absence_justifiee' => false,
			],
			[
				'code_etudiant'     => 'cj000010',
				'id_ds'             => $idsDs[6],
				'absence_justifiee' => false,
			],
		];

		$this->db->table('absence')->insertBatch($absences);
	}

	/*----------------------------------*/
	/* UTILITAIRES                      */
	/*----------------------------------*/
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
