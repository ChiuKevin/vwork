<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\PositionRequest;
use App\Services\Web\PositionService;
use Illuminate\Http\JsonResponse;

class PositionController extends Controller
{
    protected PositionService $positionService;

    public function __construct(PositionService $positionService)
    {
        $this->positionService = $positionService;
    }

    /**
     * Get positions
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return $this->positionService->getAllPositions();
    }

    /**
     * Create position
     *
     * @param PositionRequest $request
     * @return JsonResponse
     */
    public function store(PositionRequest $request): JsonResponse
    {
        return $this->positionService->createPosition($request->validated());
    }

    /**
     * Get the specific position
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        return $this->positionService->getPositionById($id);
    }

    /**
     * Update the specific position
     *
     * @param PositionRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(PositionRequest $request, string $id): JsonResponse
    {
        return $this->positionService->updatePositionById($request->validated(), $id);
    }

    /**
     * Delete the specific position
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        return $this->positionService->deletePosition($id);
    }

    /**
     * Get the position brief
     *
     * @param string $id
     * @return JsonResponse
     */
    public function showBrief(string $id): JsonResponse
    {
        return $this->positionService->getPositionBrief($id);
    }

    /**
     * Get the position employees
     *
     * @param string $id
     * @return JsonResponse
     */
    public function showEmployees(string $id): JsonResponse
    {
        return $this->positionService->getPositionEmployees($id);
    }
}
