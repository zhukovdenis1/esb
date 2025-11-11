<?php

namespace App\Modules\Admin\Dictionary\Http\Controllers;

use App\Http\Controllers\BaseController;
use App\Modules\Admin\Dictionary\Http\Requests\DisciplinePrefix\SearchDisciplinePrefixRequest;
use App\Modules\Admin\Dictionary\Http\Requests\DisciplinePrefix\SortDisciplinePrefixRequest;
use App\Modules\Admin\Dictionary\Http\Requests\DisciplinePrefix\DisciplinePrefixRequest;
use App\Modules\Admin\Dictionary\Http\Resources\DisciplinePrefix\DisciplinePrefixListCollection;
use App\Modules\Admin\Dictionary\Http\Resources\DisciplinePrefix\DisciplinePrefixResource;
use App\Models\DisciplinePrefix;
use App\Modules\Admin\Dictionary\Services\DisciplinePrefixService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DisciplinePrefixController extends BaseController
{
    public function __construct(private readonly DisciplinePrefixService $service) {}

    public function list(SortDisciplinePrefixRequest $request): DisciplinePrefixListCollection
    {
        $data = $this->service->listDisciplinePrefixes($request->validated());
        return (new DisciplinePrefixListCollection($data['items']))
            ->additional($data['meta']);
    }

    public function search(SearchDisciplinePrefixRequest $request): JsonResponse
    {
        return $this->sendResponse(
            $this->service->searchForSelect2($request->validated())
        );
    }

    public function show(DisciplinePrefix $discipline_prefix): DisciplinePrefixResource
    {
        return new DisciplinePrefixResource($discipline_prefix);
    }

    public function store(DisciplinePrefixRequest $request): DisciplinePrefixResource
    {
        return new DisciplinePrefixResource(
            $this->service->create($request->validated())
        );
    }

    public function update(DisciplinePrefixRequest $request, DisciplinePrefix $discipline_prefix): DisciplinePrefixResource
    {
        return new DisciplinePrefixResource(
            $this->service->update($request->validated(), $discipline_prefix)
        );
    }

    public function destroy(DisciplinePrefix $discipline_prefix): JsonResponse
    {
        return $this->sendResponse(
            $this->service->destroy($discipline_prefix->id)
        );
    }
}
