<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\GainShareOptionRequest;
use App\Services\Web\GainShareOptionService;
use Illuminate\Http\JsonResponse;

class GainShareOptionController extends Controller
{
    protected GainShareOptionService $gainShareOptionService;

    public function __construct(GainShareOptionService $gainShareOptionService)
    {
        $this->gainShareOptionService = $gainShareOptionService;
    }

    /**
     * Get the specific gain share option
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        return $this->gainShareOptionService->getGainShareOptionById($id);
    }

    /**
     * Update the specific gain share option
     *
     * @param GainShareOptionRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(GainShareOptionRequest $request, string $id): JsonResponse
    {
        return $this->gainShareOptionService->updateGainShareOptionById($request->validated(), $id);
    }

    /**
     * Toggle the specific gain share option
     *
     * @param GainShareOptionRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function toggle(GainShareOptionRequest $request, string $id): JsonResponse
    {
        return $this->gainShareOptionService->toggleGainShareOption($request->validated(), $id);
    }
}
