<?php

namespace App\Modules\Admin\SimpleExampleTemplate\Http\Controllers;

use App\Http\Controllers\BaseController;
use App\Modules\Admin\SimpleExampleTemplate\Http\Requests\SimpleExample\SearchSimpleExampleRequest;
use App\Modules\Admin\SimpleExampleTemplate\Http\Requests\SimpleExample\SortSimpleExampleRequest;
use App\Modules\Admin\SimpleExampleTemplate\Http\Requests\SimpleExample\SimpleExampleRequest;
use App\Modules\Admin\SimpleExampleTemplate\Http\Resources\SimpleExample\SimpleExampleListCollection;
use App\Modules\Admin\SimpleExampleTemplate\Http\Resources\SimpleExample\SimpleExampleResource;
use App\Models\SimpleExample;
use App\Modules\Admin\SimpleExampleTemplate\Services\SimpleExampleService;
use Illuminate\Http\JsonResponse;

class SimpleExampleController extends BaseController
{
    public function __construct(private readonly SimpleExampleService $service) {}

    public function list(SortSimpleExampleRequest $request): SimpleExampleListCollection
    {
        $data = $this->service->listSimpleExamples($request->validated());
        return (new SimpleExampleListCollection($data['items']))
            ->additional($data['meta']);
    }

    public function search(SearchSimpleExampleRequest $request): JsonResponse
    {
        return $this->sendResponse(
            $this->service->searchForSelect2($request->validated())
        );
    }

    public function show(SimpleExample $simple_example): SimpleExampleResource
    {
        return new SimpleExampleResource($simple_example);
    }

    public function store(SimpleExampleRequest $request): SimpleExampleResource
    {
        return new SimpleExampleResource(
            $this->service->create($request->validated())
        );
    }

    public function update(SimpleExampleRequest $request, SimpleExample $simple_example): SimpleExampleResource
    {
        return new SimpleExampleResource(
            $this->service->update($request->validated(), $simple_example)
        );
    }

    public function destroy(SimpleExample $simple_example): JsonResponse
    {
        return $this->sendResponse(
            $this->service->destroy($simple_example->id)
        );
    }
}
