<?php
namespace App\Http\Middleware;
use Closure;
class Secure {
    public function handle($request, Closure $next) {
        $r=$next($request);
        foreach(['X-Frame-Options'=>'DENY','X-Content-Type-Options'=>'nosniff','Referrer-Policy'=>'same-origin','Cache-Control'=>'no-store, private'] as $k=>$v) $r->headers->set($k,$v);
        return $r;
    }
}
