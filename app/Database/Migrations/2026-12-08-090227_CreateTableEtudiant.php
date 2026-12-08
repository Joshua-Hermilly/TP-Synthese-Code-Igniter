<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableEtudiant extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'code_etudiant' => ['type' =>   'VARCHAR', 'constraint' => '10' ],
			'nom'           => ['type' =>   'VARCHAR', 'constraint' => '100', 'null' => false],
			'prenom'        => ['type' =>   'VARCHAR', 'constraint' => '100', 'null' => false],
			'email'         => ['type' =>   'VARCHAR', 'constraint' => '100', 'null' => false , 'unique' => true],
			'classe'        => ['type' =>   'VARCHAR', 'constraint' =>   '2', 'null' => false],
			'id_semestre'   => ['type' => 'INT' , 'null' => false]

		]);

		/* Clé primaire */
		$this->forge->addKey("code_etudiant" , true);

		/* Clé étrangère */
		$this->forge->addForeignKey('id_semestre', 'semestre' , 'id_semestre', 'CASCADE', 'CASCADE' );

		/* Création de la table */
		$this->forge->createTable('etudiant');
	}

	public function down()
	{
		$this->forge->dropTable('etudiant');
	}
}
