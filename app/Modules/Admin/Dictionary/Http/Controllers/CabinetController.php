<?php

namespace App\Modules\Admin\Dictionary\Http\Controllers;

use App\Http\Controllers\BaseController;
use App\Modules\Admin\Dictionary\Http\Requests\Cabinet\SearchCabinetRequest;
use App\Modules\Admin\Dictionary\Http\Requests\Cabinet\SortCabinetRequest;
use App\Modules\Admin\Dictionary\Http\Requests\Cabinet\CabinetRequest;
use App\Modules\Admin\Dictionary\Http\Resources\Cabinet\CabinetListCollection;
use App\Modules\Admin\Dictionary\Http\Resources\Cabinet\CabinetResource;
use App\Models\Cabinet;
use App\Modules\Admin\Dictionary\Services\CabinetService;
use Illuminate\Http\JsonResponse;

class CabinetController extends BaseController
{
    public function __construct(private readonly CabinetService $service) {}

    public function list(SortCabinetRequest $request): CabinetListCollection
    {
        $data = $this->service->listCabinets($request->validated());
        return (new CabinetListCollection($data['items']))
            ->additional($data['meta']);
    }

    public function search(SearchCabinetRequest $request): JsonResponse
    {
        return $this->sendResponse(
            $this->service->searchForSelect2($request->validated())
        );
    }

    public function show(Cabinet $cabinet): CabinetResource
    {
        return new CabinetResource($cabinet);
    }

    public function store(CabinetRequest $request): CabinetResource
    {
        return new CabinetResource(
            $this->service->create($request->validated())
        );
    }

    public function update(CabinetRequest $request, Cabinet $cabinet): CabinetResource
    {
        return new CabinetResource(
            $this->service->update($request->validated(), $cabinet)
        );
    }

    public function destroy(Cabinet $cabinet): JsonResponse
    {
        return $this->sendResponse(
            $this->service->destroy($cabinet->id)
        );
    }
}
