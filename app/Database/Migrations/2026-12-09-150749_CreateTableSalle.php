<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableSalle extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'id_salle'     => ['type' => 'SERIAL'],
			'numero_salle' => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => false],
			'etage'        => ['type' => 'INT'    , 'null' => false],
			'type_salle'   => ['type' => 'type_exam','null' => false],
			'a_machine'    => ['type' => 'BOOLEAN', 'null' => false, 'default' => false],
		]);

		/* Clé primaire */
		$this->forge->addKey('id_salle', true);

		/* Contrainte  */
		$this->forge->addUniqueKey('numero_salle');
		$this->forge->addUniqueKey(['numero_salle' , 'etage']);

		/* Création de la table */
		$this->forge->createTable('salle');
	}

	public function down()
	{
		$this->forge->dropTable('salle', true);
	}
}
