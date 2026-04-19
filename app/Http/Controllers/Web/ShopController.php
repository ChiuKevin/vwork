<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\ShopRequest;
use App\Services\Web\ShopService;
use Illuminate\Http\JsonResponse;

class ShopController extends Controller
{
    protected ShopService $shopService;

    public function __construct(ShopService $shopService)
    {
        $this->shopService = $shopService;
    }

    /**
     * Get shops
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return $this->shopService->getAllShops();
    }

    /**
     * Create shop
     *
     * @param ShopRequest $request
     * @return JsonResponse
     */
    public function store(ShopRequest $request): JsonResponse
    {
        return $this->shopService->createShop($request->validated());
    }

    /**
     * Get the specific shop
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        return $this->shopService->getShopById($id);
    }

    /**
     * Update the specific shop
     *
     * @param ShopRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(ShopRequest $request, string $id): JsonResponse
    {
        return $this->shopService->updateShop($request->validated(), $id);
    }

    /**
     * Delete the specific shop
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        return $this->shopService->deleteShop($id);
    }

    /**
     * Archive the specific shop
     *
     * @param ShopRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function archive(ShopRequest $request, string $id): JsonResponse
    {
        return $this->shopService->archiveShop($request->validated(), $id);
    }
}
