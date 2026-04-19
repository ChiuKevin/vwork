<?php

namespace App\Traits;

use App\Models\File;

trait FileTrait
{
    protected function updateExtraFile(array $files, int $fileableType, int $fileableId): void
    {
        File::where('fileable_id', $fileableId)
            ->where('fileable_type', $fileableType)
            ->update(['fileable_id' => 0]);

        File::whereIn('id', $files)
            ->update(['fileable_id' => $fileableId]);
    }

    protected function deleteOriginFile(int $newFileId, int $fileableId, int $fileableType): void
    {
        $originalFile = File::where('fileable_id', $fileableId)->where('fileable_type', $fileableType)->first();
        // 傳入如果是原檔的id則不動作
        if ($originalFile && ($newFileId !== $originalFile->id)) {
            // 僅將資料庫 fileable_id 改為 0 而去除關聯
            $originalFile->update([
                'fileable_id' => 0
            ]);
        }
    }
}
