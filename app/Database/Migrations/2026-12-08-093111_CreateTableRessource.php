<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableRessource extends Migration
{
	public function up()
	{

		$this->forge->addField([
			'code_ressource' =>  ['type' => 'VARCHAR' , 'constraint' =>  10],
			'nom_ressource'  =>  ['type' => 'VARCHAR' , 'constraint' => 100],
			'id_semestre'    =>  ['type' => 'INT', 'null' => true]
		]);

		/* Clé primaire */
		$this->forge->addKey("code_ressource", true);

		/* Clé étrangère */
		$this->forge->addForeignKey("id_semestre", "semestre", "id_semestre", "CASCADE", "CASCADE");

		/* Création de la table */
		$this->forge->createTable("ressource");
	}

	public function down()
	{
		$this->forge->dropTable("ressource");
	}
}
