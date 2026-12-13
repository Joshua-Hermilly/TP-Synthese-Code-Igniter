<?php

namespace App\Enums;

enum Etat: string
{
    case PREVU      = 'PREVU';
    case REFUSE     = 'REFUSE';
    case TERMINE    = 'TERMINE';
    case EN_ATTENTE = 'EN ATTENTE';

    public function libelle(): string
    {
        return match ($this)
        {
            self::PREVU      => 'Rattrapage organisé',
            self::REFUSE     => 'Non-rattrapé',
            self::TERMINE    => 'Rattrapé',
            self::EN_ATTENTE => 'En attente',
        };
    }

    /** Libellé affiché pour un rattrapage (libelle() décrit l'état d'un DS). */
    public function libelleRattrapage(): string
    {
        return match ($this)
        {
            self::PREVU      => 'Prévu',
            self::REFUSE     => 'Annulé',
            self::TERMINE    => 'Terminé',
            self::EN_ATTENTE => 'En attente',
        };
    }

    public function classeCss(): string
    {
        return match ($this)
        {
            self::PREVU      => 'etat-prevu',
            self::REFUSE     => 'etat-refuse',
            self::TERMINE    => 'etat-termine',
            self::EN_ATTENTE => 'etat-en-attente',
        };
    }

    public static function pourSelect(): array
    {
        $options = [];
        foreach (self::cases() as $etat)
        {
            $options[$etat->value] = $etat->libelle();
        }

        return $options;
    }
}