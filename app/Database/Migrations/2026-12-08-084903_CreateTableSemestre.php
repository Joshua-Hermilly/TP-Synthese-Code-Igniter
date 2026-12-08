<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableSemestre extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'id_semestre' => ['type' => 'SERIAL'],
			'code'        => ['type' => 'VARCHAR', 'constraint' =>  2],
			'annee'       => ['type' => 'VARCHAR', 'constraint' => 15, 'null' => false],

			'UNIQUE (code, annee)'
		]);

		/* Clé primaire */
		$this->forge->addKey("id_semestre", true);

		/* Création de la table */
		$this->forge->createTable('semestre');

	}

	public function down()
	{
		$this->forge->dropTable('semestre');
	}
}
