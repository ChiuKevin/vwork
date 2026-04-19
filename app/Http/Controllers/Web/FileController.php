<?php

namespace App\Http\Controllers\Web;

use App\Exceptions\CustomException;
use App\Helps\Response;
use App\Http\Controllers\Controller;
use App\Http\Requests\Web\FileRequest;
use App\Services\Web\FileService;
use Illuminate\Http\JsonResponse;

class FileController extends Controller
{

    protected FileService $fileService;

    public function __construct(FileService $fileService)
    {
        $this->fileService = $fileService;
    }

    /**
     * Upload files.
     *
     * @param FileRequest $request
     * @return JsonResponse
     * @throws CustomException
     */
    public function store(FileRequest $request): JsonResponse
    {
        $data = $request->validated();

        if (str_starts_with($data['fileable_type'], 'company')) {
            // 如果是以 company 開頭，將強制將 fileable_id 設置為 company_id
            $data['fileable_id'] = app('company_id');
        }

        return Response::ok($this->fileService->upload($data));
    }
}
