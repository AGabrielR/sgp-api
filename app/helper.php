<?php

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Ramsey\Uuid\Uuid;

if (!function_exists('rrmdir')) {
    function rrmdir(string $path) {
        $dir = opendir($path);
        while(false !== ( $file = readdir($dir)) ) {
            if (( $file != '.' ) && ( $file != '..' )) {
                $full = $path . '/' . $file;
                if ( is_dir($full) ) {
                    rrmdir($full);
                }
                else {
                    unlink($full);
                }
            }
        }
        closedir($dir);
        rmdir($path);
    }
}

if (!function_exists('getRedisSession')) {
    function getRedisSession(): array
    {
        $userUuid = auth()->user()->uuid;

        if (!$userUuid) {
            return [];
        }

        return json_decode(Redis::connection('user-session')->get($userUuid), true);
    }
}

if (!function_exists('setRedisSession')) {
    function setRedisSession(array $session): void
    {
        Redis::connection('user-session')->set(auth()->user()->uuid,
            json_encode($session),
        );
    }
}

if (!function_exists('addToRedisSession')) {
    function addToRedisSession(string $key, mixed $value): void
    {
        $session = getRedisSession();
        $session[$key] = $value;
        setRedisSession($session);
    }
}

if (!function_exists('removeAccents')) {
    function removeAccents(string $text): bool|string
    {
        return iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
    }
}

if (!function_exists('sanitize')) {
    function sanitize(string $text): string
    {
        return preg_replace('/[^A-Za-z0-9\-]/', '', str_replace(' ', '-', mb_strtolower(removeAccents($text))));
    }
}

if (!function_exists('uuid')) {
    function uuid(): string
    {
        return Uuid::uuid4()->toString();
    }
}

if (!function_exists('unmask')) {
    function unmask(string|int $value): array|string|null
    {
        return preg_replace('/[^0-9]/', '', $value);
    }
}

if (!function_exists('generateValidationCode')) {
    function generateValidationCode(string $projectCode): string
    {
        return substr(md5($projectCode), 0, 5);
    }
}

if (!function_exists('debugBuilderToSql')) {
    function debugBuilderToSql(
        Builder $builder
    ): void {
        $addSlashes = str_replace('?', "'?'", $builder->toSql());
        $query      = vsprintf(str_replace('?', '%s', $addSlashes), $builder->getBindings());
        Log::debug($query);
    }
}

if (!function_exists('printLog')) {
    function printLog(
        mixed $print
    ): void {
        Log::debug($print);
    }
}