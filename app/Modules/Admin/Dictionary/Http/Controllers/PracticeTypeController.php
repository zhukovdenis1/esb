<?php

namespace App\Modules\Admin\Dictionary\Http\Controllers;

use App\Http\Controllers\BaseController;
use App\Modules\Admin\Dictionary\Http\Requests\PracticeType\SearchPracticeTypeRequest;
use App\Modules\Admin\Dictionary\Http\Requests\PracticeType\SortPracticeTypeRequest;
use App\Modules\Admin\Dictionary\Http\Requests\PracticeType\PracticeTypeRequest;
use App\Modules\Admin\Dictionary\Http\Resources\PracticeType\PracticeTypeListCollection;
use App\Modules\Admin\Dictionary\Http\Resources\PracticeType\PracticeTypeResource;
use App\Models\PracticeType;
use App\Modules\Admin\Dictionary\Services\PracticeTypeService;
use Illuminate\Http\JsonResponse;

class PracticeTypeController extends BaseController
{
    public function __construct(private readonly PracticeTypeService $service) {}

    public function list(SortPracticeTypeRequest $request): PracticeTypeListCollection
    {
        $data = $this->service->listPracticeTypes($request->validated());
        return (new PracticeTypeListCollection($data['items']))
            ->additional($data['meta']);
    }

    public function search(SearchPracticeTypeRequest $request): JsonResponse
    {
        return $this->sendResponse(
            $this->service->searchForSelect2($request->validated())
        );
    }

    public function show(PracticeType $practice_type): PracticeTypeResource
    {
        return new PracticeTypeResource($practice_type);
    }

    public function store(PracticeTypeRequest $request): PracticeTypeResource
    {
        return new PracticeTypeResource(
            $this->service->create($request->validated())
        );
    }

    public function update(PracticeTypeRequest $request, PracticeType $practice_type): PracticeTypeResource
    {
        return new PracticeTypeResource(
            $this->service->update($request->validated(), $practice_type)
        );
    }

    public function destroy(PracticeType $practice_type): JsonResponse
    {
        return $this->sendResponse(
            $this->service->destroy($practice_type->id)
        );
    }
}
