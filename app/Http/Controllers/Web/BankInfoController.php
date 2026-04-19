<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\BankInfoRequest;
use App\Services\Web\BankInfoService;
use Illuminate\Http\JsonResponse;

class BankInfoController extends Controller
{
    protected BankInfoService $bankInfoService;

    public function __construct(BankInfoService $bankInfoService)
    {
        $this->bankInfoService = $bankInfoService;
    }

    /**
     * Get bank infos
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return $this->bankInfoService->getAllBankInfos();
    }

    /**
     * Create bank info
     *
     * @param BankInfoRequest $request
     * @return JsonResponse
     */
    public function store(BankInfoRequest $request): JsonResponse
    {
        return $this->bankInfoService->createBankInfo($request->validated());
    }

    /**
     * Get the specific bank info
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        return $this->bankInfoService->getBankInfoById($id);
    }

    /**
     * Update the specific bank info
     *
     * @param BankInfoRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(BankInfoRequest $request, string $id): JsonResponse
    {
        return $this->bankInfoService->updateBankInfo($request->validated(), $id);
    }

    /**
     * Delete the specific bank info
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        return $this->bankInfoService->deleteBankInfo($id);
    }
}
