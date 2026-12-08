<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableEnseignant extends Migration
{
    public function up()
    {

        $this->forge->addField([
			'code'    => [ 'type' => 'VARCHAR', 'constraint' => '10' ],
			'nom'     => [ 'type' => 'VARCHAR', 'constraint' => '100', 'null' => false],
			'prenom'  => [ 'type' => 'VARCHAR', 'constraint' => '100', 'null' => false],
			'email'   => [ 'type' => 'VARCHAR', 'constraint' => '100', 'null' => false , 'unique' => true],
			'password'=> [ 'type' => 'VARCHAR', 'constraint' => '255', 'null' => false],
			'fonction'=> [ 'type' => 'VARCHAR', 'constraint' => '10' , 'null' => false],
			"CONSTRAINT check_fonction CHECK (fonction IN ('Ens', 'DE'))",
			'reset_token'   => [ 'type' => 'VARCHAR', 'constraint' => '100' , 'null' => false],
			'reset_expires' => ['type' => 'TIMESTAMP' , 'null' => true]
 
		]);

		/* Clé primaire */
		$this->forge->addKey("code" , true);

		/* Création de la table */
		$this->forge->createTable('enseignant');
    }

    public function down()
    {
        $this->forge->dropTable('enseignant');
    }
}
