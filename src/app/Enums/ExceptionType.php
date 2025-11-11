<?php

namespace App\Enums;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

enum ExceptionType: string
{
    case AUTHENTICATION = AuthenticationException::class;
    case MODEL_NOT_FOUND = ModelNotFoundException::class;
    case NOT_FOUND_HTTP = NotFoundHttpException::class;
    case VALIDATION = ValidationException::class;
    case UNKNOWN = 'unknown';

    public function getMessage(): string
    {
        return match($this) {
            self::AUTHENTICATION => 'Unauthenticated',
            self::MODEL_NOT_FOUND, self::NOT_FOUND_HTTP => 'Resource not found',
            self::VALIDATION => 'Validation failed',
            self::UNKNOWN => 'Internal Server Error',
        };
    }

    public function getStatusCode(): int
    {
        return match($this) {
            self::AUTHENTICATION => Response::HTTP_UNAUTHORIZED,
            self::MODEL_NOT_FOUND, self::NOT_FOUND_HTTP => Response::HTTP_NOT_FOUND,
            self::VALIDATION => Response::HTTP_UNPROCESSABLE_ENTITY,
            self::UNKNOWN => Response::HTTP_INTERNAL_SERVER_ERROR,
        };
    }

    public static function fromException(Throwable $exception): self
    {
        return match(get_class($exception)) {
            AuthenticationException::class => self::AUTHENTICATION,
            ModelNotFoundException::class => self::MODEL_NOT_FOUND,
            NotFoundHttpException::class => self::NOT_FOUND_HTTP,
            ValidationException::class => self::VALIDATION,
            default => self::UNKNOWN,
        };
    }
}
