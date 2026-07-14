<?php

namespace App\Models;

use App\Enums\VehicleType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CargoVehicle extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'cargo_vehicles';

    protected $fillable = [
        'name',
        'plate',
        'type',
        'inner_length_mm',
        'inner_width_mm',
        'inner_height_mm',
        'max_weight_kg',
        'usable_volume_factor',
        'door_width_mm',
        'door_height_mm',
        'active',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'type' => VehicleType::class,
            'active' => 'boolean',
            'max_weight_kg' => 'decimal:3',
            'usable_volume_factor' => 'decimal:4',
        ];
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function loadPlans(): HasMany
    {
        return $this->hasMany(LoadPlan::class, 'vehicle_id');
    }
}
