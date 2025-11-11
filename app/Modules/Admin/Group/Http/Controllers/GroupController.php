<?php

namespace App\Modules\Admin\Group\Http\Controllers;

use App\Http\Controllers\BaseController;
use App\Modules\Admin\Group\Http\Requests\Group\SortGroupRequest;
use App\Modules\Admin\Group\Http\Requests\Group\GroupRequest;
use App\Modules\Admin\Group\Http\Resources\Group\GroupListCollection;
use App\Modules\Admin\Group\Http\Resources\Group\GroupResource;
use App\Models\Group;
use App\Modules\Admin\Group\Services\GroupService;
use Illuminate\Http\JsonResponse;

class GroupController extends BaseController
{
    public function __construct(private readonly GroupService $service) {}

    public function list(SortGroupRequest $request): GroupListCollection
    {
        $data = $this->service->listGroups($request->validated());
        return (new GroupListCollection($data['items']))
            ->additional($data['meta']);
    }

    public function show(Group $group): GroupResource
    {
        return new GroupResource($this->service->showGroup($group));
    }

    public function store(GroupRequest $request): GroupResource
    {
        return new GroupResource(
            $this->service->storeGroup($request->validated())
        );
    }

    public function update(GroupRequest $request, Group $group): GroupResource
    {
        return new GroupResource(
            $this->service->updateGroup($group->id, $request->validated())
        );
    }

    public function destroy(Group $group): JsonResponse
    {
        return $this->sendResponse(
            $this->service->deleteGroup($group->id)
        );
    }
}
