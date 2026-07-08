<?php

namespace Tests\Unit\DTOs\Log;

use App\DTOs\Log\IntegrationLogFilterDTO;
use App\DTOs\Log\OperatorReadingLogFilterDTO;
use App\DTOs\Log\StatusChangeLogFilterDTO;
use App\Http\Requests\Log\IntegrationLogRequest;
use App\Http\Requests\Log\OperatorReadingLogRequest;
use App\Http\Requests\Log\StatusChangeLogRequest;
use Tests\TestCase;

class LogFilterDTOTest extends TestCase
{
    public function test_integration_log_dto_instantiation(): void
    {
        $dto = new IntegrationLogFilterDTO(
            startDate: '2026-06-01',
            endDate: '2026-06-15',
            endpoint: '/test',
            httpStatus: 200,
            perPage: 30
        );

        $this->assertSame('2026-06-01', $dto->startDate);
        $this->assertSame('2026-06-15', $dto->endDate);
        $this->assertSame('/test', $dto->endpoint);
        $this->assertSame(200, $dto->httpStatus);
        $this->assertSame(30, $dto->perPage);
    }

    public function test_integration_log_dto_from_request(): void
    {
        $request = IntegrationLogRequest::create('/logs/integration', 'GET', [
            'start_date' => '2026-06-01',
            'end_date' => '2026-06-15',
            'endpoint' => '/test',
            'http_status' => '200',
            'per_page' => '100' // Should clamp to 50
        ]);

        $dto = IntegrationLogFilterDTO::fromRequest($request);

        $this->assertSame('2026-06-01', $dto->startDate);
        $this->assertSame('2026-06-15', $dto->endDate);
        $this->assertSame('/test', $dto->endpoint);
        $this->assertSame(200, $dto->httpStatus);
        $this->assertSame(50, $dto->perPage);
    }

    public function test_status_change_log_dto_from_request(): void
    {
        $request = StatusChangeLogRequest::create('/logs/status-changes', 'GET', [
            'start_date' => '2026-06-01',
            'end_date' => '2026-06-15',
            'loading_order_id' => '019ee751-4f2d-73c2-a320-14c88c379134',
            'new_status' => 'completed',
            'per_page' => '10'
        ]);

        $dto = StatusChangeLogFilterDTO::fromRequest($request);

        $this->assertSame('2026-06-01', $dto->startDate);
        $this->assertSame('2026-06-15', $dto->endDate);
        $this->assertSame('019ee751-4f2d-73c2-a320-14c88c379134', $dto->loadingOrderId);
        $this->assertSame('completed', $dto->newStatus);
        $this->assertSame(10, $dto->perPage);
    }

    public function test_operator_reading_log_dto_from_request(): void
    {
        $request = OperatorReadingLogRequest::create('/logs/operator-readings', 'GET', [
            'start_date' => '2026-06-01',
            'end_date' => '2026-06-15',
            'loading_order_id' => '019ee751-4f2d-73c2-a320-14c88c379134',
            'operator_id' => '019ee751-4f2d-73c2-a320-14c88c379135',
            'status' => 'success',
            'scanned_code' => 'PKG-123',
            'per_page' => '25'
        ]);

        $dto = OperatorReadingLogFilterDTO::fromRequest($request);

        $this->assertSame('2026-06-01', $dto->startDate);
        $this->assertSame('2026-06-15', $dto->endDate);
        $this->assertSame('019ee751-4f2d-73c2-a320-14c88c379134', $dto->loadingOrderId);
        $this->assertSame('019ee751-4f2d-73c2-a320-14c88c379135', $dto->operatorId);
        $this->assertSame('success', $dto->status);
        $this->assertSame('PKG-123', $dto->scannedCode);
        $this->assertSame(25, $dto->perPage);
    }

    public function test_dtos_are_readonly(): void
    {
        $dto = new IntegrationLogFilterDTO(perPage: 30);
        $this->expectException(\Error::class);
        $dto->perPage = 40; // @phpstan-ignore-line
    }
}
