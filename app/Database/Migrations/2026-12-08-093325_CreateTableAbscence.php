<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableAbscence extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'id_ds'         => ['type' => 'INT'     , 'null' => false],
			'code_etudiant' => ['type' => 'VARCHAR' , 'constraint' => '10']
		]);

		/* Clé primaire */
		$this->forge->addKey(['id_ds' , 'code_etudiant' ], true);

		/* Clés étrangères */
		$this->forge->addForeignKey('id_ds'          ,       'ds',          'id_ds', 'CASCADE', 'CASCADE');
		$this->forge->addForeignKey('code_etudiant'  , 'etudiant',  'code_etudiant', 'CASCADE', 'CASCADE');

		/* Création de la table */
		$this->forge->createTable('absence');
	}

	public function down()
	{
		$this->forge->dropTable('absence');
	}
}
