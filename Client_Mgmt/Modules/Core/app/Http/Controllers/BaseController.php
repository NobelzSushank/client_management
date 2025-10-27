<?php

namespace Modules\Core\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Modules\Core\Traits\ApiResponse;
use Modules\Core\Traits\ExceptionHandler;
use Modules\Core\Traits\ResponseMessage;

abstract class BaseController extends Controller
{
    use ApiResponse;
    use ExceptionHandler;
    use ResponseMessage;

    /**
     * Response message overrides.
     *
     * @var array<string, string>
     */
    protected array $responseMessages = [];

    /**
     * Exception message overrides.
     *
     * @var array<string, string>
     */
    protected array $exceptionMessages = [];

    /**
     * Exception status code overrides.
     *
     * @var array<string, int>
     */
    protected array $exceptionStatusCodes = [];

    public function __construct()
    {
        $this->exceptionMessages = [
            ModelNotFoundException::class => $this->lang("not-found"),
        ];
    }

    /**
     * Handle an exception and format it into a JSON response.
     */
    public function handleException(object $exception): JsonResponse
    {
        // Log fatal exceptions
        $this->setFatalExceptionLog($exception);

        return $this->errorResponse(
            message: $this->getExceptionMessage($exception),
            responseCode: $this->getExceptionStatus($exception)
        );
    }
}
