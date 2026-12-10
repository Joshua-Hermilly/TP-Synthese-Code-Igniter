<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SalleSeeder extends Seeder
{
	public function run()
	{
		$salles = [
			/*----------------------------------*/
			/*            6ème étage            */
			/*----------------------------------*/

			// Salles de TD
			['numero_salle' => '602', 'etage' => 6, 'type_salle' => 'TD', 'a_machine' => false],
			['numero_salle' => '604', 'etage' => 6, 'type_salle' => 'TD', 'a_machine' => false],
			['numero_salle' => '617', 'etage' => 6, 'type_salle' => 'TD', 'a_machine' => false],
			['numero_salle' => '618', 'etage' => 6, 'type_salle' => 'TD', 'a_machine' => false],

			// Salles de DS
			['numero_salle' => '619', 'etage' => 6, 'type_salle' => 'DS', 'a_machine' => false],
			['numero_salle' => '621', 'etage' => 6, 'type_salle' => 'DS', 'a_machine' => false],

			/*----------------------------------*/
			/*            7ème étage            */
			/*----------------------------------*/

			// Salles de TD
			['numero_salle' => '702', 'etage' => 7, 'type_salle' => 'TD', 'a_machine' => false],
			['numero_salle' => '705', 'etage' => 7, 'type_salle' => 'TD', 'a_machine' => false],
			['numero_salle' => '707', 'etage' => 7, 'type_salle' => 'TD', 'a_machine' => false],

			// Salle de projets
			['numero_salle' => '709', 'etage' => 7, 'type_salle' => 'PROJET', 'a_machine' => false],

			// Salles de TP
			['numero_salle' => '712', 'etage' => 7, 'type_salle' => 'TP', 'a_machine' => true],
			['numero_salle' => '715', 'etage' => 7, 'type_salle' => 'TP', 'a_machine' => true],
			['numero_salle' => '718', 'etage' => 7, 'type_salle' => 'TP', 'a_machine' => true],
			['numero_salle' => '720', 'etage' => 7, 'type_salle' => 'TP', 'a_machine' => true],
			['numero_salle' => '722', 'etage' => 7, 'type_salle' => 'TP', 'a_machine' => true],
			['numero_salle' => '724', 'etage' => 7, 'type_salle' => 'TP', 'a_machine' => true],
			['numero_salle' => '727', 'etage' => 7, 'type_salle' => 'TP', 'a_machine' => true],
			['numero_salle' => '729', 'etage' => 7, 'type_salle' => 'TP', 'a_machine' => true],
			['numero_salle' => '731', 'etage' => 7, 'type_salle' => 'TP', 'a_machine' => true],
		];

		$this->db->table('salle')->insertBatch($salles);
	}
}