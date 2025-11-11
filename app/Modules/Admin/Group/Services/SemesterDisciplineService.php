<?php

namespace App\Modules\Admin\Group\Services;

use App\Models\Discipline;
use App\Models\SemesterDiscipline;
use App\Models\Semester;
use App\Models\Profile;
use App\Services\BaseAdminService;
use Illuminate\Support\Collection;

class SemesterDisciplineService extends BaseAdminService
{
    public function __construct()
    {
        $this->setModel(new SemesterDiscipline());
    }

    public function listBySemester(int $semesterId): Collection
    {
        $semesterDisciplines = SemesterDiscipline::query()
            ->with(['discipline', 'profile.user'])
            ->where('semester_id', $semesterId)
            ->orderByDesc('id');

        return $semesterDisciplines->get();
    }

    public function disciplinesOptions(?int $specialtyId = null): Collection
    {
        $query = Discipline::query()
            ->with('disciplinePrefix')
            ->select('id', 'name', 'parts_count', 'specialty_id', 'discipline_prefix_id')
            ->orderBy('name');

        if ($specialtyId) {
            $query->where('specialty_id', $specialtyId);
        }

        return $query->get()->map(fn($d) => [
            'value' => $d->id,
            'label' => $d->getFullNameWithPrefix(),
            'partsCount' => $d->parts_count !== null ? (int)$d->parts_count : null,
        ]);
    }

    public function profilesOptions(): Collection
    {
        return Profile::with('user')->get()->map(function ($p) {
            $label = trim(($p->user->last_name ?? '') . ' ' . ($p->user->first_name ?? '')) ?: $p->name;
            return ['value' => $p->id, 'label' => $label];
        });
    }

    public function create(array $attributes): SemesterDiscipline|array
    {
        $validationErrors = $this->validatePartAllowedAndInRange($attributes['discipline_id'], $attributes['part'] ?? null);
        if ($validationErrors) {
            return ['errors' => $validationErrors];
        }

        $exists = SemesterDiscipline::query()
            ->where('semester_id', $attributes['semester_id'])
            ->where('discipline_id', $attributes['discipline_id'])
            ->when(array_key_exists('part', $attributes), fn($q) => $q->where('part', $attributes['part']))
            ->exists();

        if ($exists) {
            return ['errors' => [
                'discipline_id' => ['Эта дисциплина уже добавлена в семестр с такой частью.'],
            ]];
        }

        return parent::create($attributes)->load(['discipline', 'profile.user']);
    }

    protected function validatePartAllowedAndInRange(int $disciplineId, ?int $part): ?array
    {
        $disc = Discipline::select('parts_count')->find($disciplineId);
        $max = $disc?->parts_count;

        if ($max === null) {
            if ($part !== null) {
                return [
                    'part' => ['Для выбранной дисциплины нельзя указывать часть.'],
                ];
            }
            return null;
        }

        $max = (int)$max;
        if ($part !== null && ($part < 1 || $part > $max)) {
            return [
                'part' => ["Часть должна быть в диапазоне от 1 до {$max}."],
            ];
        }

        return null;
    }

    public function updateModel(SemesterDiscipline $model, array $data): SemesterDiscipline|array
    {
        $validationErrors = $this->validatePartAllowedAndInRange($data['discipline_id'], $data['part'] ?? null);
        if ($validationErrors) {
            return ['errors' => $validationErrors];
        }

        $exists = SemesterDiscipline::query()
            ->where('semester_id', $model->semester_id)
            ->where('discipline_id', $data['discipline_id'])
            ->when(array_key_exists('part', $data), fn($q) => $q->where('part', $data['part']))
            ->where('id', '!=', $model->id)
            ->exists();

        if ($exists) {
            return ['errors' => [
                'discipline_id' => ['Эта дисциплина уже добавлена в семестр с такой частью.'],
            ]];
        }

        return $this->update($data, $model->id)->load(['discipline', 'profile.user']);
    }

    public function delete(SemesterDiscipline $model): void
    {
        $this->destroy($model->id);
    }

    public function getSpecialtyIdBySemester(int $semesterId): ?int
    {
        return Semester::query()
            ->join('groups', 'semesters.group_id', '=', 'groups.id')
            ->join('group_details', 'groups.id', '=', 'group_details.group_id')
            ->where('semesters.id', $semesterId)
            ->value('group_details.specialty_id');
    }
}
