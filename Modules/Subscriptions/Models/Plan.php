<?php

namespace Modules\Subscriptions\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Subscriptions\Enums\PlanStatus;

class Plan extends Model
{
    protected $table = 'sub_plans';

    // Chỉ các trường người dùng được phép nhập mới nằm trong fillable.
    // status, active_version_id, revision và created_by do server quản lý.
    protected $fillable = [
        'code',
        'name',
        'description',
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
