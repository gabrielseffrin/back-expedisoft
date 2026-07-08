<?php

namespace App\DTOs\Log;

use App\Http\Requests\Log\StatusChangeLogRequest;

readonly class StatusChangeLogFilterDTO
{
    public function __construct(
        public ?string $startDate = null,
        public ?string $endDate = null,
        public ?string $loadingOrderId = null,
        public ?string $newStatus = null,
        public int $perPage = 50,
    ) {
    }

    public static function fromRequest(StatusChangeLogRequest $request): self
    {
        return new self(
            startDate: $request->input('start_date'),
            endDate: $request->input('end_date'),
            loadingOrderId: $request->input('loading_order_id'),
            newStatus: $request->input('new_status'),
            perPage: min((int) $request->input('per_page', 50), 50),
        );
    }

    public function toArray(): array
    {
        return [
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'loading_order_id' => $this->loadingOrderId,
            'new_status' => $this->newStatus,
            'per_page' => $this->perPage,
        ];
    }
}
