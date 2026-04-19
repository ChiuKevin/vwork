<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class BaseModel extends Model
{
    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected static function booted(): void
    {
        //監聽新增事件
        static::creating(function ($model) {
            if (Schema::hasColumn($model->getTable(), 'company_id') && request()->missing('company_id')) {
                $model->company_id = app('company_id');
            }
        });

        //監聽更新事件
        static::updating(function ($model) {
            if (Schema::hasColumn($model->getTable(), 'company_id') && request()->missing('company_id')) {
                $model->company_id = app('company_id');
            }
        });

        // 添加審計日志功能
        static::created(function ($model) {
            AuditLog::create([
                'user_id' => auth()->id(),
                'table_name' => $model->getTable(),
                'record_id' => $model->id,
                'action' => 'create',
                'changes' => json_encode($model->getAttributes(),JSON_UNESCAPED_UNICODE),
            ]);
        });

        static::updated(function ($model) {
            $changes = $model->getChanges();
            if (!empty($changes)) {
                AuditLog::create([
                    'user_id' => auth()->id(),
                    'table_name' => $model->getTable(),
                    'record_id' => $model->id,
                    'action' => 'update',
                    'changes' => json_encode($changes, JSON_UNESCAPED_UNICODE),
                ]);
            }
        });

        static::deleted(function ($model) {
            AuditLog::create([
                'user_id' => auth()->id(),
                'table_name' => $model->getTable(),
                'record_id' => $model->id,
                'action' => 'delete',
                'changes' => null,
            ]);
        });
    }
}
