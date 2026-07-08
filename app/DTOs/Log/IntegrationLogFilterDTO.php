<?php

namespace App\DTOs\Log;

use App\Http\Requests\Log\IntegrationLogRequest;

readonly class IntegrationLogFilterDTO
{
    public function __construct(
        public ?string $startDate = null,
        public ?string $endDate = null,
        public ?string $endpoint = null,
        public ?int $httpStatus = null,
        public int $perPage = 50,
    ) {
    }

    public static function fromRequest(IntegrationLogRequest $request): self
    {
        return new self(
            startDate: $request->input('start_date'),
            endDate: $request->input('end_date'),
            endpoint: $request->input('endpoint'),
            httpStatus: $request->input('http_status') ? (int) $request->input('http_status') : null,
            perPage: min((int) $request->input('per_page', 50), 50),
        );
    }

    public function toArray(): array
    {
        return [
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'endpoint' => $this->endpoint,
            'http_status' => $this->httpStatus,
            'per_page' => $this->perPage,
        ];
    }
}
