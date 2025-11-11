<?php

namespace App\Modules\Admin\Group\Http\Controllers;

use App\Http\Controllers\BaseController;
use App\Modules\Admin\Group\Http\Requests\Specialty\SortSpecialtyRequest;
use App\Modules\Admin\Group\Http\Requests\Specialty\SpecialtyRequest;
use App\Modules\Admin\Group\Http\Resources\Specialty\SpecialtyListCollection;
use App\Modules\Admin\Group\Http\Resources\Specialty\SpecialtyResource;
use App\Models\Specialty;
use App\Modules\Admin\Group\Services\SpecialtyService;
use Illuminate\Http\JsonResponse;

class SpecialtyController extends BaseController
{
    public function __construct(private readonly SpecialtyService $service) {}

    public function list(SortSpecialtyRequest $request): SpecialtyListCollection
    {
        $data = $this->service->listSpecialties($request->validated());
        return (new SpecialtyListCollection($data['items']))
            ->additional($data['meta']);
    }

    public function show(Specialty $specialty): SpecialtyResource
    {
        return new SpecialtyResource($specialty);
    }

    public function store(SpecialtyRequest $request): SpecialtyResource
    {
        return new SpecialtyResource(
            $this->service->storeSpecialty($request->validated())
        );
    }

    public function update(SpecialtyRequest $request, Specialty $specialty): SpecialtyResource
    {
        return new SpecialtyResource(
            $this->service->update($request->validated(), $specialty)
        );
    }

    public function destroy(Specialty $specialty): JsonResponse
    {
        return $this->sendResponse(
            $this->service->destroy($specialty->id)
        );
    }
}
