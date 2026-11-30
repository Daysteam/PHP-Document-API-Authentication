<?php

use App\Http\Middleware\RoleMiddleware;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(fn(Request $request) => $request->is('api/*') ? null : route('login'));
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // 401: Unauthorised
        $exceptions->render(function(AuthenticationException $e, Request $request){
            if($request->is('api/*')){
                return response()->json([
                    'success' => false,
                    'code' => 401,
                    'message' => 'Anda belum login'
                ],401);
            }
        });

        // 404: Model atau route tidak ditemukan
        $exceptions->render(function(NotFoundHttpException $e, Request $request){
            if($request->is('api/*')){
                if($e->getPrevious() instanceof ModelNotFoundException){
                    $modelName = Str::lower(
                        class_basename($e->getPrevious()->getModel())
                    );

                    return response()->json([
                        'success' => false,
                        'code' => 404,
                        'message' => "Data model $modelName tidak ditemukan"
                    ],404);
                }

                return response()->json([
                    'success' => false,
                    'code' => 404,
                    'message' => "Route tidak ditemukan"
                ],404);
            }
        });

        // 429 Too many request
        $exceptions->render(function(ThrottleRequestsException $e, Request $request){
            if($request->is('api/*')){
                return response()->json([
                    'success' => false,
                    'code' => 429,
                    'message' => 'Too many request'
                ],429);
            }
        });

        // 500 Server error
        $exceptions->render(function(Throwable $e, Request $request){
            if($request->is('api/*')){
                Log::warning('Internal Server Error',[
                    'exception' => get_class($e),
                    'message'   => $e->getMessage(),
                    'file'      => $e->getFile(),
                    'line'      => $e->getLine(),
                    'url'       => $request->fullUrl(),
                    'method'    => $request->method(),
                ]);
                return response()->json([
                    'success' => false,
                    'code' => 500,
                    'message' => 'Server error'
                ],500);
            }
        });

        // 403: unauthorised
        $exceptions->render(
            function(HttpException $e, Request $request){
                if($request->is('api/*') && $e->getStatusCode() === 403){
                    return response()->json([
                        'success' => false,
                        'code' => 403,
                        'message' => "Unauthorised"
                    ],403);
                }
            }
        );
        
    })->create();
