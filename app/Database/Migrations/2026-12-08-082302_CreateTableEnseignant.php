<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableEnseignant extends Migration
{
	public function up()
	{

		$this->forge->addField([
			'code'               => ['type' =>   'VARCHAR', 'constraint' => '10' ],
			'nom'                => ['type' =>   'VARCHAR', 'constraint' => '100', 'null' => false],
			'prenom'             => ['type' =>   'VARCHAR', 'constraint' => '100', 'null' => false],
			'email'              => ['type' =>   'VARCHAR', 'constraint' => '100', 'null' => false , 'unique' => true],
			'motdepasse'         => ['type' =>   'VARCHAR', 'constraint' => '255', 'null' => false],
			'fonction'           => ['type' =>   'VARCHAR', 'constraint' => '10' , 'null' => false],
			'reset_token'        => ['type' =>   'VARCHAR', 'constraint' => '100', 'null' => true],
			'reset_expires'      => ['type' => 'TIMESTAMP', 'null' => true],
			'remember_token'     => ['type' =>   'VARCHAR', 'null' => true],
			'remember_expires_at'=> ['type' => 'TIMESTAMP', 'null' => true],
			'photo'              => ['type' =>   'VARCHAR', 'constraint' => '255', 'null' => true],

			"CONSTRAINT check_fonction CHECK (fonction IN ('ENS', 'DE'))"

		]);

		/* Clé primaire */
		$this->forge->addKey("code" , true);

		/* Création de la table */
		$this->forge->createTable('enseignant');
	}

	public function down()
	{
		$this->forge->dropTable('enseignant', true);
	}
}
