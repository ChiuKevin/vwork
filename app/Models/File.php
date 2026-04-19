<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class File extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'fileable_id',
        'fileable_type',
        'file_type',
        'file_path',
        'file_name',
        'original_file_name',
    ];

    public function getUrlAttribute()
    {
        return Storage::disk('public')->url(\App\Constants\File::FILEABLE_TYPE_PATH[$this->fileable_type] . $this->file_name);
    }

    public function fileable()
    {
        return $this->morphTo(__FUNCTION__, 'fileable_type', 'fileable_id');

    }

    public function toArray()
    {
        // 覆寫內建的 toArray() 方法
        return [
            'id'   => $this->id,
            'name' => $this->original_file_name,
            'url'  => $this->url,
        ];
    }
}
