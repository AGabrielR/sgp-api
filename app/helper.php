<?php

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

        return json_decode(\Illuminate\Support\Facades\Redis::connection('user-session')->get($userUuid), true);
    }
}
