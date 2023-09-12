<?php

namespace App\Domain\Enum;

use App\Domain\Traits\EnumArrayTrait;

enum ProjectCategoryEnum: int
{
    use EnumArrayTrait;

    case SCIENTIFIC_RESEARCH    = 1;
    case TECHNOLOGICAL_RESEARCH = 2;

    public function name(): string
    {
        return match ($this) {
            self::SCIENTIFIC_RESEARCH    => 'Pesquisa Científica',
            self::TECHNOLOGICAL_RESEARCH => 'Pesquisa Tecnológica',
        };
    }
}
