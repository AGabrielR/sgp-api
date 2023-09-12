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
}
