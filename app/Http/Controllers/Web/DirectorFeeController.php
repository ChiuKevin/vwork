<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\DirectorFeeRequest;
use App\Services\Web\DirectorFeeService;
use Illuminate\Http\JsonResponse;

class DirectorFeeController extends Controller
{
    protected DirectorFeeService $directorFeeService;

    public function __construct(DirectorFeeService $directorFeeService)
    {
        $this->directorFeeService = $directorFeeService;
    }

    /**
     * Get the specific director fee
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        return $this->directorFeeService->getDirectorFeeById($id);
    }

    /**
     * Update the specific director fee
     *
     * @param DirectorFeeRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(DirectorFeeRequest $request, string $id): JsonResponse
    {
        return $this->directorFeeService->updateDirectorFeeById($request->validated(), $id);
    }

    /**
     * Toggle the specific director fee
     *
     * @param DirectorFeeRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function toggle(DirectorFeeRequest $request, string $id): JsonResponse
    {
        return $this->directorFeeService->toggleDirectorFee($request->validated(), $id);
    }
}
