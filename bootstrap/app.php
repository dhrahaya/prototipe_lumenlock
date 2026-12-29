<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\{Exceptions, Middleware};

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', health: '/up')
    ->withMiddleware(function (Middleware $m) {
        $m->alias(['role' => \App\Http\Middleware\Role::class]);
        $m->redirectGuestsTo('/');
        $m->validateCsrfTokens(except: ['qris/callback']);
        $m->redirectUsersTo('/home');
    })
    ->withExceptions(function (Exceptions $e) {})->create();
