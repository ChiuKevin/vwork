<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Position extends BaseModel
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'code',
        'name_zh',
        'name_en',
        'company_id',
    ];

    protected $dates = ['deleted_at'];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    public function employees()
    {
        return $this->hasManyThrough(
            Employee::class, // 目標模型
            EmployeeWorkDetail::class, // 中間表模型
            'position_id', // EmployeeWorkDetail 中指向 Position 的外鍵
            'id', // Employee 表的主鍵
            'id', // Position 表的主鍵
            'employee_id' // EmployeeWorkDetail 中指向 Employee 的外鍵
        )
            ->where('employees.status', '!=', 0)
            ->whereHas('workDetail', function ($query) {
                $query->where('employment_status', '!=', 0);
            });
    }

    public function company()
    {
        return $this->belongsTo('App\Models\Company');
    }
}
