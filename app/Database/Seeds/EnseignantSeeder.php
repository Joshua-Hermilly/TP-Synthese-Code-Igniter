<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EnseignantSeeder extends Seeder
{
	public function run()
	{
		$motDePasse = password_hash('pass123', PASSWORD_DEFAULT);

		$enseignants = [
			[
				'code'     => 'de000000',
				'nom'      => 'Admin',
				'prenom'   => 'De',
				'email'    => 'de000000@etu.univ-lehavre.fr',
				'fonction' => 'DE',
			],
			[
				'code'     => 'lp000001',
				'nom'      => 'Le Pivert',
				'prenom'   => 'Phillipe',
				'email'    => 'lp000001@etu.univ-lehavre.fr',
				'fonction' => 'ENS',
			],
			[
				'code'     => 'bh000002',
				'nom'      => 'Boukachour',
				'prenom'   => 'Hadhoum',
				'email'    => 'bh000002@etu.univ-lehavre.fr',
				'fonction' => 'ENS',
			],
			[
				'code'     => 'za000003',
				'nom'      => 'Zahour',
				'prenom'   => 'Abderrazak',
				'email'    => 'za000003@etu.univ-lehavre.fr',
				'fonction' => 'ENS',
			],
			[
				'code'     => 'bj000004',
				'nom'      => 'Boukachour',
				'prenom'   => 'Jaouad',
				'email'    => 'bj000004@etu.univ-lehavre.fr',
				'fonction' => 'ENS',
			],
			[
				'code'     => 'lb000005',
				'nom'      => 'Legrix',
				'prenom'   => 'Bruno',
				'email'    => 'lb000005@etu.univ-lehavre.fr',
				'fonction' => 'ENS',
			],
			[
				'code'     => 'gq000006',
				'nom'      => 'Griette',
				'prenom'   => 'Quentin',
				'email'    => 'gq000006@etu.univ-lehavre.fr',
				'fonction' => 'ENS',
			],
			[
				'code'     => 'lq000007',
				'nom'      => 'Laffeach',
				'prenom'   => 'Quentin',
				'email'    => 'lq000007@etu.univ-lehavre.fr',
				'fonction' => 'ENS',
			],
			[
				'code'     => 'nl000008',
				'nom'      => 'Nivet',
				'prenom'   => 'Laurence',
				'email'    => 'nl000008@etu.univ-lehavre.fr',
				'fonction' => 'ENS',
			],
		];

		foreach ($enseignants as $i => $enseignant)
		{
			$enseignants[$i]['motdepasse'] = $motDePasse;
		}

		$this->db->table('enseignant')->insertBatch($enseignants);
	}
}
