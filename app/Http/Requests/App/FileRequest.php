<?php

namespace App\Http\Requests\App;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Constants\File as FileConstants;

class FileRequest extends FormRequest
{
    public function rules(): array
    {
        // 獲取輸入的 fileable_type
        $fileable_type = $this->input('fileable_type');

        return [
            'file'          => 'required|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx,ppt,pptx,txt|max:20480',
            // 如果 fileable_type 不是以 company 開頭，則 fileable_id 為必填。 對象ID假設是上傳僱員照片，則 fileable_id 就是僱員ID
            'fileable_id'   => [str_starts_with($fileable_type, 'company') ? 'nullable' : 'required'],
            // 指定上傳的類型，實際有什麼類型請參考 constants
            'fileable_type' => ['required', Rule::in(FileConstants::FILEABLE_TYPE_TEXT)]
        ];
    }
}
