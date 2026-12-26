<?php

namespace Modules\Subscriptions\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Subscriptions\Enums\PlanStatus;

class Plan extends Model
{
    protected $table = 'sub_plans';

    protected $fillable = [
        'code',
        'name',
        'description',
        'status',
        'active_version_id',
        'revision',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => PlanStatus::class,
            'active_version_id' => 'integer',
            'revision' => 'integer',
            'created_by' => 'integer',
        ];
    }
}
