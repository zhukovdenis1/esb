<?php

namespace App\Modules\Admin\Dictionary\Http\Controllers;

use App\Http\Controllers\BaseController;
use App\Modules\Admin\Dictionary\Http\Requests\PortfolioType\SearchPortfolioTypeRequest;
use App\Modules\Admin\Dictionary\Http\Requests\PortfolioType\SortPortfolioTypeRequest;
use App\Modules\Admin\Dictionary\Http\Requests\PortfolioType\PortfolioTypeRequest;
use App\Modules\Admin\Dictionary\Http\Resources\PortfolioType\PortfolioTypeListCollection;
use App\Modules\Admin\Dictionary\Http\Resources\PortfolioType\PortfolioTypeResource;
use App\Models\PortfolioType;
use App\Modules\Admin\Dictionary\Services\PortfolioTypeService;
use Illuminate\Http\JsonResponse;

class PortfolioTypeController extends BaseController
{
    public function __construct(private readonly PortfolioTypeService $service) {}

    public function list(SortPortfolioTypeRequest $request): PortfolioTypeListCollection
    {
        $data = $this->service->listPortfolioTypes($request->validated());
        return (new PortfolioTypeListCollection($data['items']))
            ->additional($data['meta']);
    }

    public function search(SearchPortfolioTypeRequest $request): JsonResponse
    {
        return $this->sendResponse(
            $this->service->searchForSelect2($request->validated())
        );
    }

    public function show(PortfolioType $portfolio_type): PortfolioTypeResource
    {
        return new PortfolioTypeResource($portfolio_type);
    }

    public function store(PortfolioTypeRequest $request): PortfolioTypeResource
    {
        return new PortfolioTypeResource(
            $this->service->create($request->validated())
        );
    }

    public function update(PortfolioTypeRequest $request, PortfolioType $portfolio_type): PortfolioTypeResource
    {
        return new PortfolioTypeResource(
            $this->service->update($request->validated(), $portfolio_type)
        );
    }

    public function destroy(PortfolioType $portfolio_type): JsonResponse
    {
        return $this->sendResponse(
            $this->service->destroy($portfolio_type->id)
        );
    }
}
