<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateType extends Migration
{
	public function up()
	{
		$db = \Config\Database::connect();

		$db->query("CREATE TYPE type_exam AS ENUM ('MACHINE', 'ORAL'  , 'PAPIER');");
		$db->query("CREATE TYPE etat      AS ENUM ('PREVU'  , 'REFUSE', 'TERMINE', 'EN ATTENTE');");
	}

	public function down()
	{
		$db = \Config\Database::connect();

		$db->query("DROP TYPE IF EXISTS type_exam CASCADE; ");
		$db->query("DROP TYPE IF EXISTS etat CASCADE;");
	}
}
