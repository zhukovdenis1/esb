<?php

namespace App\Modules\Admin\Dictionary\Http\Controllers;

use App\Http\Controllers\BaseController;
use App\Modules\Admin\Dictionary\Http\Requests\EducationStandard\SearchEducationStandardRequest;
use App\Modules\Admin\Dictionary\Http\Requests\EducationStandard\SortEducationStandardRequest;
use App\Modules\Admin\Dictionary\Http\Requests\EducationStandard\EducationStandardRequest;
use App\Modules\Admin\Dictionary\Http\Resources\EducationStandard\EducationStandardListCollection;
use App\Modules\Admin\Dictionary\Http\Resources\EducationStandard\EducationStandardResource;
use App\Models\EducationStandard;
use App\Modules\Admin\Dictionary\Services\EducationStandardService;
use Illuminate\Http\JsonResponse;

class EducationStandardController extends BaseController
{
    public function __construct(private readonly EducationStandardService $service) {}

    public function list(SortEducationStandardRequest $request): EducationStandardListCollection
    {
        $data = $this->service->listEducationStandards($request->validated());
        return (new EducationStandardListCollection($data['items']))
            ->additional($data['meta']);
    }

    public function search(SearchEducationStandardRequest $request): JsonResponse
    {
        return $this->sendResponse(
            $this->service->searchForSelect2($request->validated())
        );
    }

    public function show(EducationStandard $education_standard): EducationStandardResource
    {
        return new EducationStandardResource($education_standard);
    }

    public function store(EducationStandardRequest $request): EducationStandardResource
    {
        return new EducationStandardResource(
            $this->service->create($request->validated())
        );
    }

    public function update(EducationStandardRequest $request, EducationStandard $education_standard): EducationStandardResource
    {
        return new EducationStandardResource(
            $this->service->update($request->validated(), $education_standard)
        );
    }

    public function destroy(EducationStandard $education_standard): JsonResponse
    {
        return $this->sendResponse(
            $this->service->destroy($education_standard->id)
        );
    }
}
