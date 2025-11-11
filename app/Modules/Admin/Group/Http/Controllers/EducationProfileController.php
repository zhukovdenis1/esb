<?php

namespace App\Modules\Admin\Group\Http\Controllers;

use App\Http\Controllers\BaseController;
use App\Modules\Admin\Group\Http\Requests\EducationProfile\SortEducationProfileRequest;
use App\Modules\Admin\Group\Http\Requests\EducationProfile\EducationProfileRequest;
use App\Modules\Admin\Group\Http\Resources\EducationProfile\EducationProfileListCollection;
use App\Modules\Admin\Group\Http\Resources\EducationProfile\EducationProfileResource;
use App\Models\EducationProfile;
use App\Modules\Admin\Group\Services\EducationProfileService;
use Illuminate\Http\JsonResponse;

class EducationProfileController extends BaseController
{
    public function __construct(private readonly EducationProfileService $service) {}

    public function list(SortEducationProfileRequest $request): EducationProfileListCollection
    {
        $data = $this->service->listEducationProfiles($request->validated());
        return (new EducationProfileListCollection($data['items']))
            ->additional($data['meta']);
    }

    public function show(EducationProfile $education_profile): EducationProfileResource
    {
        return new EducationProfileResource($education_profile);
    }

    public function store(EducationProfileRequest $request): EducationProfileResource
    {
        return new EducationProfileResource(
            $this->service->storeEducationProfile($request->validated())
        );
    }

    public function update(EducationProfileRequest $request, EducationProfile $education_profile): EducationProfileResource
    {
        return new EducationProfileResource(
            $this->service->updateEducationProfile($education_profile->id, $request->validated())
        );
    }

    public function destroy(EducationProfile $education_profile): JsonResponse
    {
        return $this->sendResponse(
            $this->service->destroy($education_profile->id)
        );
    }
}
