<?php

namespace App\Modules\Admin\Group\Http\Controllers;

use App\Http\Controllers\BaseController;
use App\Modules\Admin\Group\Http\Requests\Faculty\SortFacultyRequest;
use App\Modules\Admin\Group\Http\Requests\Faculty\FacultyRequest;
use App\Modules\Admin\Group\Http\Resources\Faculty\FacultyListCollection;
use App\Modules\Admin\Group\Http\Resources\Faculty\FacultyResource;
use App\Models\Faculty;
use App\Modules\Admin\Group\Services\FacultyService;
use Illuminate\Http\JsonResponse;

class FacultyController extends BaseController
{
    public function __construct(private readonly FacultyService $service) {}

    public function list(SortFacultyRequest $request): FacultyListCollection
    {
        $data = $this->service->listFaculties($request->validated());
        return (new FacultyListCollection($data['items']))
            ->additional($data['meta']);
    }

    public function show(Faculty $faculty): FacultyResource
    {
        return new FacultyResource($faculty);
    }

    public function store(FacultyRequest $request): FacultyResource
    {
        return new FacultyResource(
            $this->service->storeFaculty($request->validated())
        );
    }

    public function update(FacultyRequest $request, Faculty $faculty): FacultyResource
    {
        return new FacultyResource(
            $this->service->updateFaculty($faculty->id, $request->validated())
        );
    }

    public function destroy(Faculty $faculty): JsonResponse
    {
        return $this->sendResponse(
            $this->service->destroy($faculty->id)
        );
    }
}
