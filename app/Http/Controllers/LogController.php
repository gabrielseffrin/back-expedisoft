<?php

namespace App\Http\Controllers;

use App\DTOs\Log\IntegrationLogFilterDTO;
use App\DTOs\Log\OperatorReadingLogFilterDTO;
use App\DTOs\Log\StatusChangeLogFilterDTO;
use App\Http\Requests\Log\IntegrationLogRequest;
use App\Http\Requests\Log\OperatorReadingLogRequest;
use App\Http\Requests\Log\StatusChangeLogRequest;
use App\Services\LogService;
use Illuminate\Http\JsonResponse;

class LogController extends Controller
{
    public function __construct(
        private readonly LogService $logService
    ) {
    }

    /**
     * GET /logs/integration
     */
    public function integrationLogs(IntegrationLogRequest $request): JsonResponse
    {
        $dto = IntegrationLogFilterDTO::fromRequest($request);
        $logs = $this->logService->getIntegrationLogs($request->user(), $dto);

        return response()->json($logs);
    }

    /**
     * GET /logs/status-changes
     */
    public function statusHistoryLogs(StatusChangeLogRequest $request): JsonResponse
    {
        $dto = StatusChangeLogFilterDTO::fromRequest($request);
        $logs = $this->logService->getStatusHistoryLogs($request->user(), $dto);

        return response()->json($logs);
    }

    /**
     * GET /logs/operator-readings
     */
    public function operatorReadingLogs(OperatorReadingLogRequest $request): JsonResponse
    {
        $dto = OperatorReadingLogFilterDTO::fromRequest($request);
        $logs = $this->logService->getOperatorReadingLogs($request->user(), $dto);

        return response()->json($logs);
    }
}
