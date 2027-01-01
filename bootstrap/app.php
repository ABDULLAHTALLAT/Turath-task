<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', channels: __DIR__.'/../routes/channels.php')
    ->withMiddleware(fn(Middleware $m)=>$m->web(append:[\App\Http\Middleware\Secure::class]))
    ->withExceptions(fn()=>null)->create();
