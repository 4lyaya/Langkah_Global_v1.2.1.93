<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\Core\Exceptions\AuthException;
use App\Core\Exceptions\DomainException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

final class Handler extends ExceptionHandler
{
    protected $dontReport = [
        DomainException::class,
        ValidationException::class,
    ];

    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->reportable(fn(Throwable $e) => null);

        // Domain exceptions → proper HTTP response
        $this->renderable(function (DomainException $e, Request $request) {
            $code = $e->getCode() ?: 400;

            if ($request->expectsJson()) {
                return new JsonResponse([
                    'success' => false,
                    'message' => $e->getMessage(),
                    'error'   => class_basename($e),
                ], $code);
            }

            return back()->with('error', $e->getMessage());
        });

        // 404
        $this->renderable(function (NotFoundHttpException $e, Request $request) {
            if ($request->expectsJson()) {
                return new JsonResponse(['success' => false, 'message' => 'Not found.'], 404);
            }
            return response()->view('errors.404', [], 404);
        });

        // 403
        $this->renderable(function (AccessDeniedHttpException $e, Request $request) {
            if ($request->expectsJson()) {
                return new JsonResponse(['success' => false, 'message' => 'Forbidden.'], 403);
            }
            return response()->view('errors.403', [], 403);
        });

        // Unauthenticated
        $this->renderable(function (AuthenticationException $e, Request $request) {
            if ($request->expectsJson()) {
                return new JsonResponse(['success' => false, 'message' => 'Unauthenticated.'], 401);
            }
            return redirect()->route('login');
        });

        // Validation
        $this->renderable(function (ValidationException $e, Request $request) {
            if ($request->expectsJson()) {
                return new JsonResponse([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors'  => $e->errors(),
                ], 422);
            }
        });
    }
}
