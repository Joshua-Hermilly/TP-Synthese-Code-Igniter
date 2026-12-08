<?php
//CREATE TYPE etat AS ENUM ('PREVU', 'REFUSE', 'TERMINE', 'EN ATTENTE');
enum Etat 
{
	case PREVU;
	case REFUSE;
	CASE TERMINE;
	CASE EN_ATTENTE;

	public function description() : string
	{
		return match ($this) 
		{
			self::PREVU       => 'Prévu',
			self::REFUSE      => 'Refusé',
			self::TERMINE     => 'Terminé',
			self::EN_ATTENTE  => 'En attent',
		};
	}
}