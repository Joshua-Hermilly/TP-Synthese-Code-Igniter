<?php
//CREATE TYPE type_exam AS ENUM ('MACHINE', 'ORAL', 'PAPIER');
enum TypeExam : string
{
	case MACHINE = "MACHINE";
	case ORAL    = "ORAL";
	CASE PAPIER  = "PAPIER";

	public function description() : string
	{
		return match ($this) 
		{
			self::MACHINE => 'Machine',
			self::ORAL    => 'Oral',
			self::PAPIER  => 'Papier',
		};
	}
}