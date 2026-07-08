<?php

namespace App\DTOs\Log;

use App\Http\Requests\Log\OperatorReadingLogRequest;

readonly class OperatorReadingLogFilterDTO
{
    public function __construct(
        public ?string $startDate = null,
        public ?string $endDate = null,
        public ?string $loadingOrderId = null,
        public ?string $operatorId = null,
        public ?string $status = null,
        public ?string $scannedCode = null,
        public int $perPage = 50,
    ) {
    }

    public static function fromRequest(OperatorReadingLogRequest $request): self
    {
        return new self(
            startDate: $request->input('start_date'),
            endDate: $request->input('end_date'),
            loadingOrderId: $request->input('loading_order_id'),
            operatorId: $request->input('operator_id'),
            status: $request->input('status'),
            scannedCode: $request->input('scanned_code'),
            perPage: min((int) $request->input('per_page', 50), 50),
        );
    }

    public function toArray(): array
    {
        return [
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'loading_order_id' => $this->loadingOrderId,
            'operator_id' => $this->operatorId,
            'status' => $this->status,
            'scanned_code' => $this->scannedCode,
            'per_page' => $this->perPage,
        ];
    }
}
