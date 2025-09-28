<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ConsoleHttpLogger
{
    public function handle(Request $request, Closure $next)
    {
        $start = microtime(true);

        $response = $next($request);

        $duration = round((microtime(true) - $start) * 1000, 2);

        $method = $request->method();
        $uri = $request->path();
        $status = $response->status();

        fwrite(fopen('php://stdout', 'w'), sprintf(
			"[%s] %s %s %s %s ~ %sms\n",
			date('Y-m-d H:i:s'),
			$request->ip(),
            $method,
            $uri,
            $status,
            $duration
        ));

        return $response;
    }
}
