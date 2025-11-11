<?php

namespace App\Modules\Admin\Announce\Http\Controllers;

use App\Http\Controllers\BaseController;
use App\Modules\Admin\Announce\Http\Requests\Announce\SortAnnounceRequest;
use App\Modules\Admin\Announce\Http\Requests\Announce\AnnounceRequest;
use App\Modules\Admin\Announce\Http\Resources\Announce\AnnounceListCollection;
use App\Modules\Admin\Announce\Http\Resources\Announce\AnnounceResource;
use App\Models\Announce;
use App\Modules\Admin\Announce\Services\AnnounceService;
use Illuminate\Http\JsonResponse;

class AnnounceController extends BaseController
{
    public function __construct(private readonly AnnounceService $service) {}

    public function list(SortAnnounceRequest $request): AnnounceListCollection
    {
        $data = $this->service->listAnnounces($request->validated());
        return (new AnnounceListCollection($data['items']))
            ->additional($data['meta']);
    }

    public function show(Announce $announce): AnnounceResource
    {
        return new AnnounceResource($announce);
    }

    public function store(AnnounceRequest $request): AnnounceResource
    {
        return new AnnounceResource(
            $this->service->create($request->validated())
        );
    }

    public function update(AnnounceRequest $request, Announce $announce): AnnounceResource
    {
        return new AnnounceResource(
            $this->service->update($request->validated(), $announce)
        );
    }

    public function destroy(Announce $announce): JsonResponse
    {
        return $this->sendResponse(
            $this->service->destroy($announce->id)
        );
    }
}
