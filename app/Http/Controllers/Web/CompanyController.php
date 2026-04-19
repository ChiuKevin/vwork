<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\CompanyRequest;
use App\Services\Web\CompanyService;
use Illuminate\Http\JsonResponse;

class CompanyController extends Controller
{
    protected CompanyService $companyService;

    public function __construct(CompanyService $companyService)
    {
        $this->companyService = $companyService;
    }

    /**
     * Get companies
     */
    public function index(): JsonResponse
    {
        return $this->companyService->getCompany(app('company_id'));
    }

    /**
     * Create companies
     */
    public function store(CompanyRequest $request): JsonResponse
    {
        $data = $request->validated();
        return $this->companyService->createCompany($data);
    }

    /**
     * Get company
     */
    public function show(): JsonResponse
    {
        return $this->companyService->getCompany(app('company_id'));
    }

    /**
     * Update company
     */
    public function update(CompanyRequest $request): JsonResponse
    {
        $data = $request->validated();
        return $this->companyService->updateCompany($data, app('company_id'));
    }

    /**
     * Delete company
     */
    public function destroy(): JsonResponse
    {
        return $this->companyService->deleteCompany(app('company_id'));
    }

    /**
     * Get company brief
     */
    public function showBrief(): JsonResponse
    {
        return $this->companyService->getCompanyBrief(app('company_id'));
    }

    /**
     * Get company organization chart
     *
     * @return JsonResponse
     */
    public function structure(): JsonResponse
    {
        return $this->companyService->getStructure();
    }
}
