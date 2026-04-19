<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExpenseRecord extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'payment_date',
        'application_date',
        'type',
        'name',
        'expense_amount',
        'actual_amount_paid',
        'reason',
        'employee_id',
        'company_id',
    ];

    protected $casts = [
        'payment_date'       => 'date',
        'application_date'   => 'date',
        'expense_amount'     => 'double',
        'actual_amount_paid' => 'double',
    ];

    protected $appends = [
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function expenseType()
    {
        return $this->belongsTo(ExpenseType::class, 'type', 'id');
    }

    public function approval()
    {
        return $this->hasOne(Approval::class, 'related_id', 'id')
            ->where('type', \App\Constants\Approval::TYPE_EXPENSE);
    }

    public function expenseReceiptFiles()
    {
        return $this->hasMany(File::class, 'fileable_id')->where('fileable_type', \App\Constants\File::FILEABLE_TYPE_EXPENSE_RECEIPT_FILE);
    }
}
