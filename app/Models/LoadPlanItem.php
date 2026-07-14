<?php

namespace App\Models;

use App\Enums\BoxRotation;
use App\Enums\UnplacedReason;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoadPlanItem extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'load_plan_items';

    protected $fillable = [
        'load_plan_id',
        'order_item_id',
        'instance',
        'placed',
        'pos_x_mm',
        'pos_y_mm',
        'pos_z_mm',
        'rotation',
        'load_sequence',
        'manually_adjusted',
        'unplaced_reason',
    ];

    protected function casts(): array
    {
        return [
            'placed' => 'boolean',
            'manually_adjusted' => 'boolean',
            'rotation' => BoxRotation::class,
            'unplaced_reason' => UnplacedReason::class,
        ];
    }

    public function loadPlan(): BelongsTo
    {
        return $this->belongsTo(LoadPlan::class);
    }

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }
}
