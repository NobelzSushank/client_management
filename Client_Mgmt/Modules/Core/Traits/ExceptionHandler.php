<?php

namespace Modules\Core\Traits;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

trait ExceptionHandler
{
    protected array $exceptionMessages = [];
    protected array $exceptionStatusCodes = [];

    public function getExceptionStatus(object $exception): int
    {
        $defaultResponseCode = $this->getDefaultExceptionCode($exception);
        $exceptionClass = $this->getExceptionClass($exception);

        $defaultExceptionCodes = $this->getExceptionCodes();

        return array_merge(
            $defaultExceptionCodes,
            $this->exceptionStatusCodes
        )[$exceptionClass] ?? $defaultResponseCode;
    }

    public function getExceptionMessage(object $exception): string
    {
        $exceptionClass = $this->getExceptionClass($exception);

        $exceptionMessage = array_merge([
            ValidationException::class => json_encode(
                method_exists($exception, "errors")
                    ? $exception->errors()
                    : []
            ),
            NotFoundHttpException::class => "Page not found",
        ], $this->exceptionMessages)[$exceptionClass] ?? $exception->getMessage();

        // Handle QueryException (PDO codes)
        if ($exception instanceof QueryException && isset($exception->errorInfo[1])) {
            switch ($exception->errorInfo[1]) {
                case 1062: // Duplicate entry
                    $exceptionMessage = $exception->errorInfo[2] ?? "Duplicate entry.";
                    break;

                case 1364: // Field doesn't have a default value
                    $exceptionMessage = $exception->errorInfo[2] ?? $exception->getMessage();
                    break;

                case 1451: // Cannot delete or update a parent row
                    $exceptionMessage = $exception->errorInfo[2] ?? "Cannot delete or update a parent row.";
                    break;

                default:
                    $exceptionMessage = $exception->getMessage();
                    break;
            }
        }

        return $exceptionMessage;
    }

    private function formatValidationErrors(ValidationException $exception): string
    {
        if (method_exists($exception, "errors")) {
            $errors = $exception->errors();
            return collect($errors)->flatten()->first() ?? "Validation failed.";
        }
        return "Validation failed.";
    }

    private function getDefaultExceptionCode(object $exception): int
    {
        return $exception->getCode() !== 0
            ? (int) $exception->getCode()
            : Response::HTTP_INTERNAL_SERVER_ERROR;
    }

    private function getExceptionClass(object $exception): string
    {
        return get_class($exception);
    }

    private function getExceptionCodes(): array
    {
        return [
            ValidationException::class => Response::HTTP_UNPROCESSABLE_ENTITY, // 422
            ModelNotFoundException::class => Response::HTTP_NOT_FOUND,        // 404
            QueryException::class => Response::HTTP_BAD_REQUEST,              // 400
            UnauthorizedHttpException::class => Response::HTTP_UNAUTHORIZED,  // 401
            AuthenticationException::class => Response::HTTP_UNAUTHORIZED,    // 401
            AuthorizationException::class => Response::HTTP_FORBIDDEN,        // 403
            NotFoundHttpException::class => Response::HTTP_NOT_FOUND,         // 404
        ];
    }

    private function setFatalExceptionLog(object $exception): void
    {
        $exceptionClass = $this->getExceptionClass($exception);
        $fatalExceptions = $this->getExceptionCodes();

        unset($fatalExceptions[QueryException::class]);

        $message = $this->getExceptionMessage($exception);
        $context = $this->getExceptionContext($exception);

        // Log if exception class is not in the safe list
        if (!array_key_exists($exceptionClass, $fatalExceptions)) {
            Log::error($message, $context);
        }
    }

    private function getExceptionContext(object $exception): array
    {
        $context = [
            "request" => [
                "headers" => request()?->header(),
                "parameters" => request()?->query(),
                "request_url_path" => request()?->fullUrl(),
            ],
            "trace" => $exception->getTrace(),
        ];

        if ($exception instanceof QueryException) {
            $context["trace"] = [
                "sql" => $exception->getSql(),
                "bindings" => $exception->getBindings(),
            ];
        }

        return $context;
    }
}