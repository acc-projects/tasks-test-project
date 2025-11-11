<?php

namespace App\Exceptions;

use App\Enums\ExceptionType;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class Handler
{
    /**
     * Основной метод обработки исключений
     */
    public function __invoke(Exceptions $exceptions): Exceptions
    {
        $exceptions->dontFlash([
            'current_password',
            'password',
            'password_confirmation',
        ]);

        $exceptions->renderable(function (Throwable $e, Request $request) {
            if ($request->is('api/*')) {
                return $this->handleApiException($e);
            }
            return null;
        });

        return $exceptions;
    }

    /**
     * Обработка API исключений с использованием enum
     */
    protected function handleApiException(Throwable $exception): JsonResponse
    {
        $exceptionType = ExceptionType::fromException($exception);

        // Логирование (кроме 404 ошибок)
        if ($exceptionType !== ExceptionType::MODEL_NOT_FOUND &&
            $exceptionType !== ExceptionType::NOT_FOUND_HTTP) {
            $this->logException($exception);
        }

        $responseData = $this->prepareResponseData($exceptionType, $exception);

        return response()->json($responseData, $exceptionType->getStatusCode());
    }

    /**
     * Подготовка данных для JSON ответа
     */
    protected function prepareResponseData(ExceptionType $type, Throwable $exception): array
    {
        $data = [
            'success' => false,
            'message' => $type->getMessage(),
        ];

        // Добавляем ошибки валидации если это ValidationException
        if ($type === ExceptionType::VALIDATION && $exception instanceof ValidationException) {
            $data['errors'] = $exception->errors();
        }

        // Добавляем отладочную информацию в development режиме
        if (config('app.debug')) {
            $data['debug'] = $this->prepareDebugData($exception);
        }

        return $data;
    }

    /**
     * Подготовка отладочных данных
     */
    protected function prepareDebugData(Throwable $exception): array
    {
        return [
            'exception' => get_class($exception),
            'message' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'trace' => $exception->getTrace(),
        ];
    }

    /**
     * Логирование исключения
     */
    protected function logException(Throwable $exception): void
    {
        Log::error('API Exception: ', [
            'message' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'url' => request()->fullUrl(),
            'method' => request()->method(),
        ]);
    }
}
