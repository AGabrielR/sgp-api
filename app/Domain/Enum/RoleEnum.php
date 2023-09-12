<?php

namespace App\Domain\Enum;

use App\Domain\Traits\EnumArrayTrait;

enum RoleEnum: int
{
    use EnumArrayTrait;

    case ADMINISTRATOR     = 1;
    case TEACHER           = 2;
    case EVALUATOR         = 3;
    case SUPPORT           = 4;
    case EVENT_COORDINATOR = 5;
    case ADVISOR_PROFESSOR = 6;

    public function name(): string
    {
        return match ($this) {
            self::ADMINISTRATOR     => 'Administrador',
            self::TEACHER           => 'Professor',
            self::EVALUATOR         => 'Avaliador',
            self::SUPPORT           => 'Suporte Técnico',
            self::EVENT_COORDINATOR => 'Coordenação do Evento',
            self::ADVISOR_PROFESSOR => 'Professor Orientador',
        };
    }

    public function searchable(): string
    {
        return match ($this) {
            self::ADMINISTRATOR     => 'administrator',
            self::TEACHER           => 'teacher',
            self::EVALUATOR         => 'evaluator',
            self::SUPPORT           => 'support',
            self::EVENT_COORDINATOR => 'event-coordinator',
            self::ADVISOR_PROFESSOR => 'advisor-professor',
        };
    }

    public function admin(): bool
    {
        return match ($this) {
            self::ADMINISTRATOR,
            self::SUPPORT,
            self::EVENT_COORDINATOR => true,
            self::TEACHER,
            self::EVALUATOR,
            self::ADVISOR_PROFESSOR => false,
        };
    }

    public function evaluator(): bool
    {
        return match ($this) {
            self::ADMINISTRATOR,
            self::SUPPORT,
            self::EVENT_COORDINATOR => false,
            self::TEACHER,
            self::EVALUATOR,
            self::ADVISOR_PROFESSOR => true,
        };
    }

    public function level(): int
    {
        return match ($this) {
            self::ADMINISTRATOR,
            self::SUPPORT           => 1,
            self::EVENT_COORDINATOR => 2,
            self::TEACHER,
            self::EVALUATOR,
            self::ADVISOR_PROFESSOR => 10,
        };
    }

    public function uuid(): string
    {
        return match ($this) {
            self::ADMINISTRATOR     => '4ace9486-e99e-4768-beaf-c4372ad1d3df',
            self::TEACHER           => '9b98f2c2-7fc4-4d3a-b10e-9256b782d6f3',
            self::EVALUATOR         => 'ab60cffa-6f99-4f2c-a791-3b58f255e661',
            self::SUPPORT           => '34154d29-a7ee-4f60-aee7-93ad6ade4d28',
            self::EVENT_COORDINATOR => '122fb72c-d6ad-4f68-8ed3-a6116f6c1ba5',
            self::ADVISOR_PROFESSOR => '166caeee-7931-4b61-b9a7-92752244685b',
        };
    }
}
