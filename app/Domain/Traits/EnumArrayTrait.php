<?php

namespace App\Domain\Traits;

use Illuminate\Support\Arr;
use ReflectionEnum;

trait EnumArrayTrait
{
    public static function names(): array
    {
        return array_column(self::cases(), 'name');
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function array(): array
    {
        return array_combine(self::values(), self::names());
    }

    public static function listEnumInfo(string $method): array
    {
        return Arr::map(self::cases(), fn ($case) => $case->$method());
    }

    public static function tryFromName(string $name): ?static
    {
        $reflection = new ReflectionEnum(static::class);

        return $reflection->hasCase($name)
            ? $reflection->getCase($name)->getValue()
            : null;
    }
}
