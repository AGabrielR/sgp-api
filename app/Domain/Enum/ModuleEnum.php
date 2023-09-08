<?php

namespace App\Domain\Enum;

use App\Domain\Traits\EnumArrayTrait;

enum ModuleEnum: int
{
    use EnumArrayTrait;

    case KNOWLEDGE_AREAS = 1;
    case PROJECTS        = 2;
    case REPORTS         = 3;
    case EVENTS          = 4;
    case EVALUATIONS     = 5;
    case USERS           = 6;

    public function name(): string
    {
        return match ($this) {
            self::KNOWLEDGE_AREAS => 'Área de Conhecimento',
            self::PROJECTS        => 'Projetos',
            self::REPORTS         => 'Relatórios',
            self::EVENTS          => 'Eventos',
            self::EVALUATIONS     => 'Avaliações',
            self::USERS           => 'Usuários',
        };
    }

    public function searchable(): string
    {
        return match ($this) {
            self::KNOWLEDGE_AREAS => 'knowledge-areas',
            self::PROJECTS        => 'projects',
            self::REPORTS         => 'reports',
            self::EVENTS          => 'events',
            self::EVALUATIONS     => 'evaluations',
            self::USERS           => 'users',
        };
    }
}
