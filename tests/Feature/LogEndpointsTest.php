<?php

namespace Tests\Feature;

use App\Models\IntegrationLog;
use App\Models\LoadingOrder;
use App\Models\OrderStatusHistory;
use App\Models\ScanLogs;
use App\Models\User;
use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LogEndpointsTest extends TestCase
{
    use RefreshDatabase;

    private User $gestorUser;
    private User $operadorUser;
    private string $gestorToken;
    private string $operadorToken;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.integration.api_key' => '123456']);

        $this->gestorUser = User::factory()->create([
            'email' => 'gestor@email.com',
            'password' => Hash::make('password'),
            'rule' => 'gestor',
        ]);
        $this->gestorToken = $this->gestorUser->createToken('gestor-token')->plainTextToken;

        $this->operadorUser = User::factory()->create([
            'email' => 'operador@email.com',
            'password' => Hash::make('password'),
            'rule' => 'operador',
        ]);
        $this->operadorToken = $this->operadorUser->createToken('operador-token')->plainTextToken;
    }

    private function getIntegrationHeaders(): array
    {
        return ['X-API-KEY' => '123456'];
    }

    private function buildOrderPayload(string $externalId, string $customerName = 'Acme Corp', string $packageCode = 'PKG-123'): array
    {
        return [
            'source_system' => 'SAP',
            'loadingOrder' => [
                'external_id' => $externalId,
                'issue_date' => now()->format('Y-m-d'),
                'status' => 'pending',

                'customer' => [
                    'external_id' => 'CUST-' . fake()->numerify('####'),
                    'name' => $customerName,
                ],

                'destination' => [
                    'external_id' => 'DEST-' . fake()->numerify('####'),
                    'name' => fake()->company(),
                    'address' => fake()->address(),
                    'city' => fake()->city(),
                    'state' => fake()->stateAbbr(),
                    'postal_code' => fake()->numerify('########'),
                ],

                'carrier' => [
                    'external_id' => 'CARR-' . fake()->numerify('####'),
                    'name' => fake()->company(),
                ],

                'vehicle' => [
                    'external_id' => 'VEH-' . fake()->numerify('####'),
                    'vehiclePlate' => fake()->bothify('???-####'),
                ],

                'driver' => [
                    'external_id' => 'DRIV-' . fake()->numerify('####'),
                    'name' => fake()->name(),
                ],

                'items' => [
                    [
                        'product_sku' => fake()->bothify('PRD-###'),
                        'product_description' => fake()->sentence(),
                        'quantity' => 10,
                        'unit' => 'pcs',
                        'packages' => [
                            [
                                'unique_package_code' => $packageCode,
                                'quantity_in_package' => 10,
                            ]
                        ],
                    ],
                ],
            ]
        ];
    }

    public function test_it_denies_unauthenticated_requests(): void
    {
        $this->getJson('/api/logs/integration')->assertStatus(401);
        $this->getJson('/api/logs/status-changes')->assertStatus(401);
        $this->getJson('/api/logs/operator-readings')->assertStatus(401);
    }

    public function test_it_enforces_30_day_limit_for_operators(): void
    {
        // Querying for 31 days should fail for operator
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->operadorToken,
        ])->getJson('/api/logs/operator-readings?start_date=2026-01-01&end_date=2026-02-02');

        $response->assertStatus(422)
            ->assertJsonFragment([
                'message' => 'Consultas de períodos superiores a 30 dias não são permitidas para operadores.'
            ]);
    }

    public function test_it_allows_longer_periods_for_managers(): void
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->gestorToken,
        ])->getJson('/api/logs/operator-readings?start_date=2026-01-01&end_date=2026-03-01');

        $response->assertStatus(200);
    }

    public function test_integration_logs_endpoint(): void
    {
        // Create sample logs
        IntegrationLog::query()->create([
            'endpoint' => '/api/integration/order',
            'payload' => ['test' => 'data'],
            'http_status' => 202,
            'received_at' => Carbon::now()->subDays(2),
        ]);

        IntegrationLog::query()->create([
            'endpoint' => '/api/integration/user',
            'payload' => ['test' => 'data'],
            'http_status' => 400,
            'received_at' => Carbon::now()->subDays(1),
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->gestorToken,
        ])->getJson('/api/logs/integration?per_page=1');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'endpoint', 'payload', 'http_status', 'received_at']
                ],
                'path',
                'per_page',
                'next_page_url',
                'prev_page_url'
            ]);
        
        $this->assertCount(1, $response->json('data'));
    }

    public function test_status_changes_logs_endpoint(): void
    {
        $payload = $this->buildOrderPayload('ORD-STATUS-123');
        $this->postJson('/api/integration/order', $payload, $this->getIntegrationHeaders())->assertStatus(202);
        
        $order = LoadingOrder::query()->where('external_id', 'ORD-STATUS-123')->firstOrFail();

        OrderStatusHistory::query()->create([
            'loading_order_id' => $order->id,
            'old_status' => 'pending',
            'new_status' => 'in_progress',
            'changed_by' => $this->gestorUser->id,
            'changed_at' => Carbon::now()->subDays(2),
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->gestorToken,
        ])->getJson('/api/logs/status-changes');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'loading_order_id', 'old_status', 'new_status', 'changed_by', 'changed_at']
                ]
            ]);
    }

    public function test_operator_readings_logs_endpoint(): void
    {
        ScanLogs::query()->create([
            'loading_order_id' => null,
            'operator_id' => $this->operadorUser->id,
            'scanned_code' => 'PKG-123',
            'status' => 'success',
            'customer_name' => 'Acme Corp',
            'operator_name' => 'John Operator',
            'created_at' => Carbon::now()->subDays(1),
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->gestorToken,
        ])->getJson('/api/logs/operator-readings');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'loading_order_id', 'operator_id', 'scanned_code', 'status', 'customer_name', 'operator_name', 'created_at']
                ]
            ])
            ->assertJsonFragment([
                'customer_name' => 'Acme Corp',
                'operator_name' => 'John Operator',
            ]);
    }

    public function test_it_desnormalizes_names_when_creating_scan_logs(): void
    {
        $packageCode = 'PKG-TEST-123';
        $payload = $this->buildOrderPayload('ORD-SCAN-123', 'Empresa Teste', $packageCode);
        $this->postJson('/api/integration/order', $payload, $this->getIntegrationHeaders())->assertStatus(202);

        $order = LoadingOrder::query()->where('external_id', 'ORD-SCAN-123')->firstOrFail();
        
        // Associate the operator to the order and set to in_progress so checklisting is allowed
        $order->update([
            'operator_id' => $this->operadorUser->id,
            'status' => 'in_progress',
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->operadorToken,
        ])->postJson("/api/order/{$order->id}/checklist", [
            'qr_code' => $packageCode,
        ]);

        $response->assertStatus(200);

        // Check if log is created with desnormalized values
        $this->assertDatabaseHas('scan_logs', [
            'loading_order_id' => $order->id,
            'operator_id' => $this->operadorUser->id,
            'scanned_code' => $packageCode,
            'status' => 'success',
            'customer_name' => 'Empresa Teste',
            'operator_name' => $this->operadorUser->name,
        ]);
    }
}
