<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateTableRattrapage extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'id_rattrapage'   => ['type' => 'SERIAL'],
			'id_ds'           => ['type' => 'INT'      , 'null' => false],
			'code_enseignant' => ['type' => 'VARCHAR'  , 'constraint' => '10','null' => false ],
			'date_rattrapage' => ['type' => 'DATE'     , 'null' => false, ],
			'duree_minutes'   => ['type' => 'INT'      , 'null' => false, ],
			'heure_debut'     => ['type' => 'TIME'     , 'null' => true],
			'etat'            => ['type' => 'etat'     , 'null' => false,'default' => 'EN ATTENTE'],
			'mail_envoye'     => ['type' => 'BOOLEAN'  , 'null' => true, 'default' => false],
			'date_creation'   => ['type' => 'TIMESTAMP', 'null' => true, 'default' => new RawSql('CURRENT_TIMESTAMP')],
			'salle'           => ['type' => 'VARCHAR'  , 'constraint' => '10','null' => true],
			'type_exam'       => ['type' => 'type_exam', 'null' => false],
		]);

		/* Clé primaire */
		$this->forge->addKey('id_rattrapage', true);

		/* Clés étrangères */
		$this->forge->addForeignKey('id_ds', 'ds', 'id_ds', 'CASCADE', 'CASCADE');
		$this->forge->addForeignKey('code_enseignant', 'enseignant', 'code', 'CASCADE', 'CASCADE');

		/* Création de la table */
		$this->forge->createTable('rattrapage');

		/* absence est créée avant rattrapage : sa clé étrangère vers rattrapage est ajoutée ici */
		$this->db->query('ALTER TABLE absence ADD CONSTRAINT absence_id_rattrapage_foreign
		                  FOREIGN KEY (id_rattrapage) REFERENCES rattrapage (id_rattrapage) ON DELETE SET NULL ON UPDATE CASCADE');
	}

	public function down()
	{
		$this->db->query('ALTER TABLE absence DROP CONSTRAINT IF EXISTS absence_id_rattrapage_foreign');
		$this->forge->dropTable('rattrapage');
	}
}
