<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: ['theme', 'temp_unit']);
        $middleware->redirectGuestsTo('/');
        $middleware->alias(['admin' => \App\Http\Middleware\EnsureAdmin::class]);
        $middleware->web(append: [ThrottleRequests::class.':120,1']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (HttpException $e, $request) {
            if ($request->expectsJson()) {
                return null;
            }

            if ($e->getStatusCode() === 419) {
                return redirect()->back()->with('alert', 'Страница устарела. Повторите действие ещё раз.');
            }

            if ($e->getStatusCode() === 429) {
                if ($request->isMethod('POST')) {
                    return redirect()->back()->with('alert', 'Слишком много запросов. Подождите минуту и повторите попытку.');
                }

                return response('<p style="font-family:sans-serif;padding:2em">Слишком много запросов. Подождите минуту и обновите страницу.</p>', 429);
            }
        });
    })->create();
