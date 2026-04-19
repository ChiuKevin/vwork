<?php

namespace App\Services\Web;

use App\Models\File;
use App\Constants\File as FileConstants;
use App\Exceptions\CustomException;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileService
{
    public function upload(array $data): array
    {
        $ext = $data['file']->extension();
        $original_file_name = $_FILES['file']['name'];
        $filename = time() . '_' . Str::random(10) . '.' . $ext;
        $fileableType = FileConstants::FILEABLE_TYPE[$data['fileable_type']];
        $filePath = FileConstants::FILEABLE_TYPE_PATH[$fileableType];
        $fileType = 0;
        switch ($ext) {
            case 'jpeg':
            case 'jpg':
                $fileType = FileConstants::FILE_TYPE_JPG;
                break;
            case 'png':
                $fileType = FileConstants::FILE_TYPE_PNG;
                break;
            case 'pdf':
                $fileType = FileConstants::FILE_TYPE_PDF;
                break;
            case 'doc':
                $fileType = FileConstants::FILE_TYPE_DOC;
                break;
            case 'docx':
                $fileType = FileConstants::FILE_TYPE_DOCX;
                break;
            case 'xls':
                $fileType = FileConstants::FILE_TYPE_XLS;
                break;
            case 'xlsx':
                $fileType = FileConstants::FILE_TYPE_XLSX;
                break;
            case 'ppt':
                $fileType = FileConstants::FILE_TYPE_PPT;
                break;
            case 'pptx':
                $fileType = FileConstants::FILE_TYPE_PPTX;
                break;
            case 'txt':
                $fileType = FileConstants::FILE_TYPE_TXT;
                break;
        }

        DB::connection()->beginTransaction();
        try {
            $data['file']->storeAs($filePath, $filename, 'public');
            $file = File::create([
                'fileable_id'        => $data['fileable_id'],
                'fileable_type'      => $fileableType,
                'file_type'          => $fileType,
                'file_path'          => $filePath . $filename,
                'file_name'          => $filename,
                'original_file_name' => $original_file_name,
            ]);
            $fileId = $file->id;
            DB::connection()->commit();
        } catch (Exception $e) {
            DB::connection()->rollback();
            // 過程出錯要刪除存在主機上的檔案
            if (Storage::disk('public')->exists($filePath . $filename)) {
                Storage::disk('public')->delete($filePath . $filename);
            }

            throw new CustomException('File uploaded gets thn exception', $e->getMessage());
        }

        return [
            'file_id' => $fileId,
            'name'    => $original_file_name,
            'url'     => env('APP_URL') . '/storage/' . $filePath . $filename,
        ];
    }
}
