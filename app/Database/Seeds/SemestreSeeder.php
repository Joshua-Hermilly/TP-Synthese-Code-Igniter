<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Semestres S1 à S6 de l'année 2025-2026.
 */
class SemestreSeeder extends Seeder
{
	public function run()
	{
		$semestres = [
			[
				'code'  => 'S1',
				'annee' => '2025-2026',
			],
			[
				'code'  => 'S2',
				'annee' => '2025-2026',
			],
			[
				'code'  => 'S3',
				'annee' => '2025-2026',
			],
			[
				'code'  => 'S4',
				'annee' => '2025-2026',
			],
			[
				'code'  => 'S5',
				'annee' => '2025-2026',
			],
			[
				'code'  => 'S6',
				'annee' => '2025-2026',
			],
		];

		$this->db->table('semestre')->insertBatch($semestres);
	}
}
