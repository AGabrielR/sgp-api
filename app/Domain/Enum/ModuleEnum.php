<?php

namespace App\Domain\Enum;

use App\Domain\Traits\EnumArrayTrait;

enum ModuleEnum: int
{
    use EnumArrayTrait;

    case PROJETOS = 1;
}
