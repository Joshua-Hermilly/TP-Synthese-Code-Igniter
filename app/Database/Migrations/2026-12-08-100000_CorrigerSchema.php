<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Corrige les écarts entre les migrations et le code de l'application.
 */
class CorrigerSchema extends Migration
{
	public function up()
	{
		/*----------------------------------*/
		/*            ENSEIGNANT            */
		/*----------------------------------*/

		/* Le code utilise 'ENS' et 'DE' */
		$this->db->query('ALTER TABLE enseignant DROP CONSTRAINT IF EXISTS check_fonction');
		$this->db->query("ALTER TABLE enseignant ADD CONSTRAINT check_fonction CHECK (fonction IN ('ENS', 'DE'))");

		/* Le jeton n'existe que pendant une réinitialisation */
		$this->db->query('ALTER TABLE enseignant ALTER COLUMN reset_token DROP NOT NULL');

		/* Faute de frappe */
		$this->db->query('ALTER TABLE enseignant RENAME COLUMN remeber_token TO remember_token');

		/* Photo de profil */
		$this->forge->addColumn('enseignant', [
			'photo' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
		]);


		/*----------------------------------*/
		/*            RESSOURCE             */
		/*----------------------------------*/

		/* Espace en trop dans le nom de la colonne */
		$this->db->query('ALTER TABLE ressource RENAME COLUMN "nom_ressource " TO nom_ressource');

		/* Semestre de la ressource (listes déroulantes par semestre) */
		$this->forge->addColumn('ressource', [
			'id_semestre' => ['type' => 'INT', 'null' => true],
		]);
		$this->db->query('ALTER TABLE ressource ADD CONSTRAINT ressource_id_semestre_foreign
		                  FOREIGN KEY (id_semestre) REFERENCES semestre (id_semestre) ON DELETE CASCADE ON UPDATE CASCADE');


		/*----------------------------------*/
		/*             ABSENCE              */
		/*----------------------------------*/

		/* Absence justifiée + convocation au rattrapage */
		$this->forge->addColumn('absence', [
			'absence_justifiee' => ['type' => 'BOOLEAN', 'null' => false, 'default' => false],
			'id_rattrapage'     => ['type' => 'INT'    , 'null' => true],
		]);
		$this->db->query('ALTER TABLE absence ADD CONSTRAINT absence_id_rattrapage_foreign
		                  FOREIGN KEY (id_rattrapage) REFERENCES rattrapage (id_rattrapage) ON DELETE SET NULL ON UPDATE CASCADE');
	}

	public function down()
	{
		$this->db->query('ALTER TABLE absence DROP CONSTRAINT IF EXISTS absence_id_rattrapage_foreign');
		$this->forge->dropColumn('absence', ['absence_justifiee', 'id_rattrapage']);

		$this->db->query('ALTER TABLE ressource DROP CONSTRAINT IF EXISTS ressource_id_semestre_foreign');
		$this->forge->dropColumn('ressource', 'id_semestre');
		$this->db->query('ALTER TABLE ressource RENAME COLUMN nom_ressource TO "nom_ressource "');

		$this->forge->dropColumn('enseignant', 'photo');
		$this->db->query('ALTER TABLE enseignant RENAME COLUMN remember_token TO remeber_token');
		$this->db->query("UPDATE enseignant SET reset_token = '' WHERE reset_token IS NULL");
		$this->db->query('ALTER TABLE enseignant ALTER COLUMN reset_token SET NOT NULL');
		$this->db->query('ALTER TABLE enseignant DROP CONSTRAINT IF EXISTS check_fonction');
		$this->db->query("ALTER TABLE enseignant ADD CONSTRAINT check_fonction CHECK (fonction IN ('Ens', 'DE'))");
	}
}
