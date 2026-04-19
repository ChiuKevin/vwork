<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Constants\BankInfo as BankInfoConstant;

class BankInfo extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'type',
        'bank_code',
        'account_name',
        'account_number',
        'related_id',
        'remarks',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = [
        'type_text',
        'type_value',
        'bank_code_text',
        'bank_code_value',
    ];

    public function getTypeTextAttribute()
    {
        return !is_null($this->type) ? __('translations.bank_info.type.' . BankInfoConstant::TYPE_TEXT[$this->type] ?? null) : null;
    }

    public function getTypeValueAttribute()
    {
        return !is_null($this->type) ? BankInfoConstant::TYPE_TEXT[$this->type] : null;
    }

    public function getBankCodeTextAttribute()
    {
        return !is_null($this->bank_code)
            ? __('translations.bank_info.bank_code.' . (BankInfoConstant::BANK_CODE_TEXT[$this->bank_code] ?? null))
            : null;
    }

    public function getBankCodeValueAttribute()
    {
        return !is_null($this->bank_code) ? BankInfoConstant::BANK_CODE_TEXT[$this->bank_code] : null;
    }

    public function related()
    {
        return $this->morphTo(__FUNCTION__, 'type', 'related_id');
    }

    public function bankFile()
    {
        return $this->hasOne(File::class, 'fileable_id')->where('fileable_type', \App\Constants\File::FILEABLE_TYPE_COMPANY_BANK_FILE);
    }
}
