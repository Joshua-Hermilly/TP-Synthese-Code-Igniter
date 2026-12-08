<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableEnseignantRessource extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'code_enseignant' => ['type' => 'VARCHAR' , 'constraint' => 10],
			'code_ressource'  => ['type' => 'VARCHAR' , 'constraint' => 10]
		]);

		/* Clé primaire */
		$this->forge->addKey(['code_enseignant' ,'code_ressource'], true);

		/* Clé étrangère */
		$this->forge->addForeignKey('code_enseignant','enseignant' ,'code'           , 'CASCADE' , 'CASCADE');
		$this->forge->addForeignKey('code_ressource' ,'ressource'  ,'code_ressource' , 'CASCADE' , 'CASCADE');

		/* Création de la table */
		$this->forge->createTable("enseignantRessource");
	}

	public function down()
	{
		$this->forge->dropTable('enseignantRessource');
	}
}
