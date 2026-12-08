<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableDs extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'id_ds'           => ['type' => 'SERIAL'],
			'id_semestre'     => ['type' => 'INT'      , 'null' => false],
			'date_ds'         => ['type' => 'DATE'     , 'null' => false],
			'duree_minutes'   => ['type' => 'INT'      , 'null' => false],
			'type_exam'       => ['type' => 'type_exam', 'null' => false],
			'code_ressource'  => ['type' => 'VARCHAR'  , 'constraint' => '10', 'null'  => false ],
			'code_enseignant' => ['type' => 'VARCHAR'  , 'constraint' => '10', 'null'  => false ],
			'etat'            => ['type' => 'etat'     , 'null' => false, 'default'    => 'EN ATTENTE'],
		]);

		/* Clé primaire */
		$this->forge->addKey('id_ds', true);

		/* Clés étrangères */
		$this->forge->addForeignKey('code_ressource' ,  'ressource',  'code_ressource', 'CASCADE', 'CASCADE');
		$this->forge->addForeignKey('id_semestre'    ,   'semestre',     'id_semestre', 'CASCADE', 'CASCADE');
		$this->forge->addForeignKey('code_enseignant', 'enseignant',            'code', 'CASCADE', 'CASCADE');

		/* Création de la table */
		$this->forge->createTable('ds');
	}

	public function down()
	{
		$this->forge->dropTable('ds');
	}

}
