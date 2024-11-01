<?php

namespace App\Domain\Enum;

use App\Domain\Traits\EnumArrayTrait;

enum ProjectTeachingLevelEnum: int
{
    use EnumArrayTrait;

    case ELEMENTARY_SCHOOL = 1;
    case HIGH_SCHOOL       = 2;

    public function name(): string
    {
        return match ($this) {
            self::ELEMENTARY_SCHOOL => 'Ensino Fundamental',
            self::HIGH_SCHOOL       => 'Ensino Médio',
        };
    }

    public static function findBySanitizedName(string $nameSanitized): ?ProjectTeachingLevelEnum
    {
        return match ($nameSanitized) {
            'ensino-fundamental' => self::ELEMENTARY_SCHOOL,
            'ensino-medio',
            'ensino-tecnico'     => self::HIGH_SCHOOL,
            default              => null
        };
    }

    public static function findByModality(string $modality): ?ProjectTeachingLevelEnum
    {
        return match ($modality) {
            'Resumo - nível fundamental' => self::ELEMENTARY_SCHOOL,
            'Resumo - nível médio'       => self::HIGH_SCHOOL,
            default                      => null
        };
    }
}
