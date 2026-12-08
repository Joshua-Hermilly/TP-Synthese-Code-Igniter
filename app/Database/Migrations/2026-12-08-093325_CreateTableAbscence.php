<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableAbscence extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'id_ds'             => ['type' => 'INT'     , 'null' => false],
			'code_etudiant'     => ['type' => 'VARCHAR' , 'constraint' => '10'],
			'absence_justifiee' => ['type' => 'BOOLEAN', 'null' => false, 'default' => false],
			'id_rattrapage'     => ['type' => 'INT'    , 'null' => true]
		]);

		/* Clé primaire */
		$this->forge->addKey(['id_ds' , 'code_etudiant' ], true);

		/* Clés étrangères */
		$this->forge->addForeignKey('id_ds'          ,        'ds',          'id_ds', 'CASCADE', 'CASCADE');
		$this->forge->addForeignKey('code_etudiant'  ,  'etudiant',  'code_etudiant', 'CASCADE', 'CASCADE');
		$this->forge->addForeignKey('id_rattrapage'  ,'rattrapage',  'id_rattrapage', 'CASCADE', 'SET NULL');

		/* Création de la table */
		$this->forge->createTable('absence');
	}

	public function down()
	{
		$this->forge->dropTable('absence');
	}
}
