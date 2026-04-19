<?php

namespace App\Http\Controllers\Web;

use App\Exceptions\NotFoundException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Web\TaxFormRequest;
use App\Services\Web\TaxFormService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TaxFormController extends Controller
{
    protected TaxFormService $taxFormService;

    public function __construct(TaxFormService $taxFormService)
    {
        $this->taxFormService = $taxFormService;
    }

    /**
     * Get all tax form records
     *
     * @param TaxFormRequest $request
     * @return JsonResponse
     */
    public function index(TaxFormRequest $request): JsonResponse
    {
        return $this->taxFormService->getAllTaxFormRecords($request->validated());
    }

    /**
     * Get the specific tax form group record
     *
     * @param string $group_key
     * @return JsonResponse
     */
    public function show(string $group_key): JsonResponse
    {
        return $this->taxFormService->getTaxFormRecordById($group_key);
    }

    /**
     * Generate and download employees' IR56 tax forms
     *
     * @param TaxFormRequest $request
     * @return StreamedResponse|BinaryFileResponse
     */
    public function generateAndDownloadTaxForms(TaxFormRequest $request): StreamedResponse|BinaryFileResponse
    {
        return $this->taxFormService->generateAndDownloadTaxForms($request->validated());
    }

    /**
     * Download specific IR56 tax form
     *
     * @param string $id
     * @return StreamedResponse|BinaryFileResponse
     */
    public function downloadTaxForm(string $id): StreamedResponse|BinaryFileResponse
    {
        return $this->taxFormService->downloadTaxForm($id);
    }

    /**
     * Download templates of IR56 tax form
     *
     * @param string $tax_form_category
     * @return BinaryFileResponse
     * @throws NotFoundException
     */
    public function downloadTaxFormsTemplate(string $tax_form_category): BinaryFileResponse
    {
        return $this->taxFormService->downloadTaxFormsTemplate($tax_form_category);
    }
}
