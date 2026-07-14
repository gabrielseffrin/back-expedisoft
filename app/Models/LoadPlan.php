<?php

namespace App\Models;

use App\Enums\LoadPlanStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoadPlan extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'load_plans';

    protected $fillable = [
        'order_id',
        'vehicle_id',
        'status',
        'algorithm_version',
        'volume_utilization',
        'weight_utilization',
        'cog_x_mm',
        'cog_y_mm',
        'cog_z_mm',
        'unplaced_count',
        'failure_reason',
        'computation_ms',
        'approved_by',
        'approved_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => LoadPlanStatus::class,
            'volume_utilization' => 'decimal:4',
            'weight_utilization' => 'decimal:4',
            'approved_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(LoadingOrder::class, 'order_id');
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(CargoVehicle::class, 'vehicle_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(LoadPlanItem::class);
    }
}
