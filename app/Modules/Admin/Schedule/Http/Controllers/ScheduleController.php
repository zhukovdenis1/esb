<?php

namespace App\Modules\Admin\Schedule\Http\Controllers;

use App\Http\Controllers\BaseController;
use App\Modules\Admin\Schedule\Http\Requests\Schedule\SortScheduleRequest;
use App\Modules\Admin\Schedule\Http\Requests\Schedule\ScheduleRequest;
use App\Modules\Admin\Schedule\Http\Resources\Schedule\ScheduleListCollection;
use App\Modules\Admin\Schedule\Http\Resources\Schedule\ScheduleResource;
use App\Models\Schedule;
use App\Modules\Admin\Schedule\Services\ScheduleService;
use Illuminate\Http\JsonResponse;

class ScheduleController extends BaseController
{
    public function __construct(private readonly ScheduleService $service) {}

    public function list(SortScheduleRequest $request): ScheduleListCollection
    {
        $data = $this->service->listSchedules($request->validated());
        return (new ScheduleListCollection($data['items']))
            ->additional($data['meta']);
    }

    public function show(Schedule $schedule): ScheduleResource
    {
        return new ScheduleResource($schedule);
    }

    public function store(ScheduleRequest $request): ScheduleResource
    {
        return new ScheduleResource(
            $this->service->storeSchedule($request->validated())
        );
    }

    public function update(ScheduleRequest $request, Schedule $schedule): ScheduleResource
    {
        return new ScheduleResource(
            $this->service->updateSchedule($request->validated(), $schedule)
        );
    }

    public function destroy(Schedule $schedule): JsonResponse
    {
        return $this->sendResponse(
            $this->service->deleteSchedule($schedule->id)
        );
    }
}
