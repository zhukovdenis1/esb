<?php

namespace App\Modules\Admin\Schedule\Services;

use App\Models\Schedule;
use App\Models\Group;
use App\Services\BaseAdminService;
use App\Traits\QueryFilterTrait;
use App\Traits\ServiceAddonTrait;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;


class ScheduleService extends BaseAdminService
{
    use QueryFilterTrait;
    use ServiceAddonTrait;

    public function __construct(Schedule $schedule)
    {
        $this->setModel($schedule);
    }

    public function findScheduleById(int $id): ?array
    {
        $schedule = $this->find($id);

        if (!$schedule) {
            return null;
        }

        $schedule->load(['unremote_details'])->load(['remote_details']);

        $scheduleData = $schedule->toArray();
        $scheduleData['group_ids'] = $schedule->groups->pluck('id')->toArray();
        $scheduleData['duration'] = (function(int $seconds) {
            $hours = floor($seconds / 3600);
            $remainingSeconds = $seconds % 3600;
            $minutes = floor($remainingSeconds / 60);
            return sprintf('%02d:%02d', $hours, $minutes);
        })($scheduleData['duration']);

        return $scheduleData;
    }

    public function listSchedules(array $attributes, bool $export = false): array|Collection
    {
        $dbQuery = $this->model->select(
            'remote_schedule_details.*',
            'unremote_schedule_details.*',
            'schedule.*',
            DB::raw("CASE WHEN discipline_prefixes.name IS NOT NULL AND discipline_prefixes.name != '' THEN CONCAT(discipline_prefixes.name, ' ', disciplines.name) ELSE disciplines.name END as discipline_name"),
            DB::raw("CONCAT_WS(' ', users.last_name, users.first_name, users.middle_name) as teacher_name"),
        )
            ->leftJoin('remote_schedule_details', 'remote_schedule_details.schedule_id', '=', 'schedule.id')
            ->leftJoin('unremote_schedule_details', 'unremote_schedule_details.schedule_id', '=', 'schedule.id')
            ->leftJoin('disciplines', 'schedule.discipline_id', '=', 'disciplines.id')
            ->leftJoin('discipline_prefixes', 'disciplines.discipline_prefix_id', '=', 'discipline_prefixes.id')
            ->leftJoin('profiles', 'schedule.profile_id', '=', 'profiles.id')
            ->leftJoin('users', 'users.id', '=', 'profiles.user_id');


        $this->applyAddonFilter($dbQuery, $attributes, [
            'id' => ['type' => 'exact', 'column' => 'schedule.id'],
            'title' => 'like',
            'date_time' => 'exact',
            'discipline_id' => 'exact',
            'profile_id' => 'exact',
            'faculty_id' => 'exact',
            'is_cancel' => 'exact',
            'type' => 'exact',
            'created_at' => 'date',
            'updated_at' => 'date',
        ]);

        $this->applyAddonSorting($dbQuery, $attributes, [
            'created_at' => 'schedule.created_at',
            'updated_at' => 'schedule.updated_at',
        ]);

        if ($export) {
            return $dbQuery->get();
        }

        return $this->applyPagination($dbQuery, $attributes['limit'] ?? 20, 'schedule.id');
    }

    public function storeSchedule(array $attributes): Schedule
    {
        if (isset($attributes['duration'])) {
            $attributes['duration'] = $this->timeToSeconds($attributes['duration']);
        }
        try {
            DB::beginTransaction();

            $schedule = $this->model->create($attributes);

            if (isset($attributes['remote_details']) && $attributes['type'] == 'remote') {
                $scheduleRemoteData = array_merge($attributes['remote_details'], ['schedule_id' => $schedule->id]);
                $schedule->remote_details()->create($scheduleRemoteData);
            }
            if (isset($attributes['unremote_details']) && $attributes['type'] == 'unremote') {
                $scheduleUnremoteData = array_merge($attributes['unremote_details'], ['schedule_id' => $schedule->id]);
                $schedule->unremote_details()->create($scheduleUnremoteData);
            }

            if (isset($attributes['group_ids'])) {
                $schedule->groups()->attach($attributes['group_ids']);
            }

            DB::commit();

            if (isset($attributes['remote_details'])) {
                $schedule->load(['remote_details']);
            }
            if (isset($attributes['unremote_details'])) {
                $schedule->load(['unremote_details']);
            }

            return $schedule;

        } catch (\Exception $e) {
            \DB::rollBack();

            throw $e;
        }
    }

    public function updateSchedule(array $attributes, Schedule $schedule): Schedule
    {
        if (isset($attributes['duration'])) {
            $attributes['duration'] = $this->timeToSeconds($attributes['duration']);
        }
        try {
            DB::beginTransaction();

            if (!$schedule) {
                return $this->getErrorMessage('error', 'Расписание не найдено');
            }

            $schedule->update($attributes);

            if (isset($attributes['remote_details']) && $attributes['type'] == 'remote') {
                if ($schedule->remote_details) {
                    $schedule->remote_details->update($attributes['remote_details']);
                } else {
                    $scheduleRemoteDetailData = array_merge($attributes['remote_details'], ['schedule_id' => $schedule->id]);
                    $schedule->remote_details()->create($scheduleRemoteDetailData);
                }
            }

            if (isset($attributes['unremote_details']) && $attributes['type'] == 'unremote') {
                if ($schedule->unremote_details) {
                    $schedule->unremote_details->update($attributes['unremote_details']);
                } else {
                    $scheduleUnremote_detailsData = array_merge($attributes['unremote_details'], ['schedule_id' => $schedule->id]);
                    $schedule->unremote_details()->create($scheduleUnremote_detailsData);
                }
            }

            if (isset($attributes['group_ids'])) {
                $schedule->groups()->sync($attributes['group_ids']);
            } else {
                $schedule->groups()->detach();
            }

            DB::commit();

            if (isset($attributes['remote_details']) && $attributes['type'] == 'remote') {
                $schedule->load(['remote_details']);
            }
            if (isset($attributes['unremote_details']) && $attributes['type'] == 'unremote') {
                $schedule->load(['unremote_details']);
            }

            return $schedule;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function deleteSchedule(int $id): bool
    {
        try {
            DB::beginTransaction();

            $schedule = $this->find($id);

            if (!$schedule) {
                return false;
            }

            if ($schedule->remote_details) {
                $schedule->remote_details->delete();
            }

            if ($schedule->unremote_details) {
                $schedule->unremote_details->delete();
            }

            if ($schedule->groups) {
                $schedule->groups()->detach();
            }

            $schedule->delete();

            DB::commit();

            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            return false;
        }
    }

    protected function timeToSeconds(string $time): int {
        [$hours, $minutes] = explode(':', $time);
        return (int)$hours * 3600 + (int)$minutes * 60;
    }

    /**
     * @param array $attributes
     * @return array
     */
    public function searchGroups(array $attributes): array
    {
        $q = $attributes['q'] ?? null;

        return $this->searchSelect2(
            Group::class,
            $q,
            [
                'searchCallback' => fn(Builder $qb, $needle) => $needle !== null && $needle !== ''
                    ? $this->ciLike($qb, 'name', $needle)
                    : $qb,
            ]
        );
    }


}
