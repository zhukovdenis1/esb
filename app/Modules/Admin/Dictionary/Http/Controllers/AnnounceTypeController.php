<?php

namespace App\Modules\Admin\Dictionary\Http\Controllers;

use App\Http\Controllers\BaseController;
use App\Modules\Admin\Dictionary\Http\Requests\AnnounceType\SearchAnnounceTypeRequest;
use App\Modules\Admin\Dictionary\Http\Requests\AnnounceType\SortAnnounceTypeRequest;
use App\Modules\Admin\Dictionary\Http\Requests\AnnounceType\AnnounceTypeRequest;
use App\Modules\Admin\Dictionary\Http\Resources\AnnounceType\AnnounceTypeListCollection;
use App\Modules\Admin\Dictionary\Http\Resources\AnnounceType\AnnounceTypeResource;
use App\Models\AnnounceType;
use App\Modules\Admin\Dictionary\Services\AnnounceTypeService;
use Illuminate\Http\JsonResponse;

class AnnounceTypeController extends BaseController
{
    public function __construct(private readonly AnnounceTypeService $service) {}

    public function list(SortAnnounceTypeRequest $request): AnnounceTypeListCollection
    {
        $data = $this->service->listAnnounceTypes($request->validated());
        return (new AnnounceTypeListCollection($data['items']))
            ->additional($data['meta']);
    }

    public function search(SearchAnnounceTypeRequest $request): JsonResponse
    {
        return $this->sendResponse(
            $this->service->searchForSelect2($request->validated())
        );
    }

    public function show(AnnounceType $announce_type): AnnounceTypeResource
    {
        return new AnnounceTypeResource($announce_type);
    }

    public function store(AnnounceTypeRequest $request): AnnounceTypeResource
    {
        return new AnnounceTypeResource(
            $this->service->create($request->validated())
        );
    }

    public function update(AnnounceTypeRequest $request, AnnounceType $announce_type): AnnounceTypeResource
    {
        return new AnnounceTypeResource(
            $this->service->update($request->validated(), $announce_type)
        );
    }

    public function destroy(AnnounceType $announce_type): JsonResponse
    {
        return $this->sendResponse(
            $this->service->destroy($announce_type->id)
        );
    }
}
