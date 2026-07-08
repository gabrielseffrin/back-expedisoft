<?php

namespace App\Services;

use App\DTOs\Log\IntegrationLogFilterDTO;
use App\DTOs\Log\OperatorReadingLogFilterDTO;
use App\DTOs\Log\StatusChangeLogFilterDTO;
use App\Models\IntegrationLog;
use App\Models\OrderStatusHistory;
use App\Models\ScanLogs;
use App\Models\User;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class LogService
{
    /**
     * Resolve start and end dates based on rules and request filters.
     * Enforces the 30-day limit for operators.
     */
    private function resolveDateRange(?User $user, ?string $startDateInput, ?string $endDateInput): array
    {
        if (!$startDateInput) {
            $start = Carbon::now()->subDays(7)->startOfDay();
            $end = $endDateInput ? Carbon::parse($endDateInput)->endOfDay() : Carbon::now();
        } else {
            $start = Carbon::parse($startDateInput)->startOfDay();
            $end = $endDateInput ? Carbon::parse($endDateInput)->endOfDay() : Carbon::now();

            if ($user && $user->rule === 'operador' && $start->diffInDays($end) > 30) {
                throw ValidationException::withMessages([
                    'start_date' => ['Consultas de períodos superiores a 30 dias não são permitidas para operadores.']
                ]);
            }
        }

        return [$start, $end];
    }

    /**
     * Get integration logs.
     */
    public function getIntegrationLogs(?User $user, IntegrationLogFilterDTO $dto): CursorPaginator
    {
        [$start, $end] = $this->resolveDateRange($user, $dto->startDate, $dto->endDate);

        $query = IntegrationLog::query()
            ->whereBetween('received_at', [$start, $end]);

        if (!empty($dto->endpoint)) {
            $query->where('endpoint', 'like', '%' . $dto->endpoint . '%');
        }

        if (isset($dto->httpStatus)) {
            $query->where('http_status', $dto->httpStatus);
        }

        return $query->orderBy('received_at', 'desc')
            ->cursorPaginate($dto->perPage);
    }

    /**
     * Get status history logs.
     */
    public function getStatusHistoryLogs(?User $user, StatusChangeLogFilterDTO $dto): CursorPaginator
    {
        [$start, $end] = $this->resolveDateRange($user, $dto->startDate, $dto->endDate);

        $query = OrderStatusHistory::query()
            ->whereBetween('changed_at', [$start, $end]);

        if (!empty($dto->loadingOrderId)) {
            $query->where('loading_order_id', $dto->loadingOrderId);
        }

        if (!empty($dto->newStatus)) {
            $query->where('new_status', $dto->newStatus);
        }

        return $query->orderBy('changed_at', 'desc')
            ->cursorPaginate($dto->perPage);
    }

    /**
     * Get operator readings logs.
     */
    public function getOperatorReadingLogs(?User $user, OperatorReadingLogFilterDTO $dto): CursorPaginator
    {
        [$start, $end] = $this->resolveDateRange($user, $dto->startDate, $dto->endDate);

        $query = ScanLogs::query()
            ->whereBetween('created_at', [$start, $end]);

        if (!empty($dto->loadingOrderId)) {
            $query->where('loading_order_id', $dto->loadingOrderId);
        }

        if (!empty($dto->operatorId)) {
            $query->where('operator_id', $dto->operatorId);
        }

        if (!empty($dto->status)) {
            $query->where('status', $dto->status);
        }

        if (!empty($dto->scannedCode)) {
            $query->where('scanned_code', $dto->scannedCode);
        }

        return $query->orderBy('created_at', 'desc')
            ->cursorPaginate($dto->perPage);
    }
}
