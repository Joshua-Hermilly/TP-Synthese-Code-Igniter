<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Ressources enseignées par chaque enseignant.
 */
class EnseignantRessourceSeeder extends Seeder
{
	public function run()
	{
		$liens = [
			[ 'code_enseignant' => 'lp000001', 'code_ressource' => 'R1.01' ],
			[ 'code_enseignant' => 'bh000002', 'code_ressource' => 'R1.02' ],
			[ 'code_enseignant' => 'za000003', 'code_ressource' => 'R1.03' ],
			[ 'code_enseignant' => 'bj000004', 'code_ressource' => 'R1.04' ],
			[ 'code_enseignant' => 'bh000002', 'code_ressource' => 'R1.05' ],
			[ 'code_enseignant' => 'lb000005', 'code_ressource' => 'R1.06' ],
			[ 'code_enseignant' => 'gq000006', 'code_ressource' => 'R1.07' ],
			[ 'code_enseignant' => 'lq000007', 'code_ressource' => 'R1.08' ],
			[ 'code_enseignant' => 'lq000007', 'code_ressource' => 'R1.09' ],
			[ 'code_enseignant' => 'nl000008', 'code_ressource' => 'R1.11' ],
			[ 'code_enseignant' => 'lp000001', 'code_ressource' => 'R2.01' ],
			[ 'code_enseignant' => 'lp000001', 'code_ressource' => 'R2.02' ],
			[ 'code_enseignant' => 'lp000001', 'code_ressource' => 'R2.03' ],
			[ 'code_enseignant' => 'lb000005', 'code_ressource' => 'R2.04' ],
			[ 'code_enseignant' => 'lb000005', 'code_ressource' => 'R2.05' ],
			[ 'code_enseignant' => 'lb000005', 'code_ressource' => 'R2.07' ],
			[ 'code_enseignant' => 'gq000006', 'code_ressource' => 'R2.09' ],
			[ 'code_enseignant' => 'lq000007', 'code_ressource' => 'R2.10' ],
			[ 'code_enseignant' => 'lq000007', 'code_ressource' => 'R2.11' ],
		];

		$this->db->table('enseignantRessource')->insertBatch($liens);
	}
}
