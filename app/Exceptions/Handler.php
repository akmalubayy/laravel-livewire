<?php

namespace App\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    private function unauthorized($request, Throwable $exception)
    {
        if ($request->expectsJson()) {
            return response()->json(['error' => $exception->getMessage()], 403);
        }

        // flash()->warning($exception->getMessage());
        return redirect()->route('main.dashboard')->with('error', $exception->getMessage());
    }

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function render($request, Throwable $e)
    {
        // if($this->isHttpException($e))
        // {
        //     // dd($e->getStatusCode());
        //     switch($e->getStatusCode()) {
        //         case '404':
        //             return redirect()->route('main.dashboard')->with('error', 'Oops tidak ada page yang dituju');
        //             break;
        //         case '500':
        //             return redirect()->route('main.dashboard')->with('error', 'Oops terjadi kesalahan');
        //             break;
        //         default:
        //             return $this->renderHttpException($e);
        //             break;
        //     }

        // } elseif($e instanceof AuthorizationException) {
        //     return $this->unauthorized($request, $e);
        // } else {
        //     return parent::render($request, $e);
        // }
    }
}
