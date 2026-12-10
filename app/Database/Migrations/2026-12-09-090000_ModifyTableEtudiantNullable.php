<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ModifyTableEtudiantNullable extends Migration
{
	public function up()
	{
		$this->db->query('ALTER TABLE etudiant ALTER COLUMN classe      DROP NOT NULL');
		$this->db->query('ALTER TABLE etudiant ALTER COLUMN email       DROP NOT NULL');
		$this->db->query('ALTER TABLE etudiant ALTER COLUMN id_semestre DROP NOT NULL');
	}

	public function down()
	{
		$this->db->query('ALTER TABLE etudiant ALTER COLUMN classe      SET NOT NULL');
		$this->db->query('ALTER TABLE etudiant ALTER COLUMN email       SET NOT NULL');
		$this->db->query('ALTER TABLE etudiant ALTER COLUMN id_semestre SET NOT NULL');
	}
}
