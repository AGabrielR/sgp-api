<?php

namespace App\Domain\Enum;

use App\Domain\Traits\EnumArrayTrait;

enum KnowledgeAreasEnum: int
{
    use EnumArrayTrait;

    case BIOLOGICAL_HEALTH        = 1;
    case EXACT_EARTH              = 2;
    case HUMAN                    = 3;
    case AGRICULTURAL_ENGINEERING = 4;
    case MULTIDISCIPLINARY        = 5;

    public function name(): string
    {
        return match ($this) {
            self::BIOLOGICAL_HEALTH        => 'Ciências Biológicas e da Saúde',
            self::EXACT_EARTH              => 'Ciências Exatas e da Terra',
            self::HUMAN                    => 'Ciências Humanas, Sociais Aplicadas e Linguística e Artes',
            self::AGRICULTURAL_ENGINEERING => 'Ciências Agrárias e Engenharias',
            self::MULTIDISCIPLINARY        => 'Multidisciplinar',
        };
    }

    public function prefix(): string
    {
        return match ($this) {
            self::BIOLOGICAL_HEALTH        => 'CBS',
            self::EXACT_EARTH              => 'CET',
            self::HUMAN                    => 'CHSAL',
            self::AGRICULTURAL_ENGINEERING => 'CAE',
            self::MULTIDISCIPLINARY        => 'MDIS',

        };
    }

    public static function findByPrefix(string $prefix): ?KnowledgeAreasEnum
    {
        return match ($prefix) {
            'CBS'   => self::BIOLOGICAL_HEALTH,
            'CET'   => self::EXACT_EARTH,
            'CHSAL' => self::HUMAN,
            'CAE'   => self::AGRICULTURAL_ENGINEERING,
            'MDIS'  => self::MULTIDISCIPLINARY,
            default => null,
        };
    }

    public static function findByName(string $name): ?KnowledgeAreasEnum
    {
        return match ($name) {
            'Ciências Biológicas e da Saúde'                            => self::BIOLOGICAL_HEALTH,
            'Ciências Exatas e da Terra'                                => self::EXACT_EARTH,
            'Ciências Humanas Sociais Aplicadas e Linguística e Artes'  => self::HUMAN,
            'Ciências Agrárias e Engenharias'                           => self::AGRICULTURAL_ENGINEERING,
            'Multidisciplinar'                                          => self::MULTIDISCIPLINARY,
            default                                                     => null,
        };
    }

}
