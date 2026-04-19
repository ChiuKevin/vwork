<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\GradeRequest;
use App\Services\Web\GradeService;
use Illuminate\Http\JsonResponse;

class GradeController extends Controller
{
    protected GradeService $gradeService;

    public function __construct(GradeService $gradeService)
    {
        $this->gradeService = $gradeService;
    }

    /**
     * Get grades
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return $this->gradeService->getAllRecords();
    }

    /**
     * Create grade
     *
     * @param GradeRequest $request
     * @return JsonResponse
     */
    public function store(GradeRequest $request): JsonResponse
    {
        return $this->gradeService->createRecord($request->validated());
    }

    /**
     * Get the specific grade
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        return $this->gradeService->getRecordById($id);
    }

    /**
     * Update the specific grade
     *
     * @param GradeRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(GradeRequest $request, string $id): JsonResponse
    {
        return $this->gradeService->updateRecordById($request->validated(), $id);
    }

    /**
     * Toggle the specific grade status
     *
     * @param GradeRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function toggle(GradeRequest $request, string $id): JsonResponse
    {
        return $this->gradeService->toggleRecord($request->validated(), $id);
    }

    /**
     * Filter employees for grades
     *
     * @param GradeRequest $request
     * @return JsonResponse
     */
    public function filterEmployees(GradeRequest $request): JsonResponse
    {
        return $this->gradeService->filterEmployeesByConditions($request->validated());
    }
}
