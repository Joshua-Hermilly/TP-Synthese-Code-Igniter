<?php

namespace App\Enums;

enum TypeExam: string
{
    case MACHINE = 'MACHINE';
    case ORAL    = 'ORAL';
    case PAPIER  = 'PAPIER';

    public function libelle(): string
    {
        return match ($this)
        {
            self::MACHINE => 'Machine',
            self::ORAL    => 'Oral',
            self::PAPIER  => 'Papier',
        };
    }

    public static function pourSelect(): array
    {
        $options = [];
        foreach (self::cases() as $type)
        {
            $options[$type->value] = $type->libelle();
        }

        return $options;
    }

    public static function pourInList(): string
    {
        return implode(',', array_column(self::cases(), 'value'));
    }
}