<?php

namespace App\Modules\Admin\Group\Services;

use App\Models\Group;
use App\Services\BaseAdminService;

use App\Traits\QueryFilterTrait;
use App\Traits\ServiceAddonTrait;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;


class GroupService extends BaseAdminService
{
    use QueryFilterTrait;
    use ServiceAddonTrait;

    public function __construct(Group $group)
    {
        $this->setModel($group);
    }

    public function findGroupById(int $id): ?Group
    {
        $group = $this->find($id);

        if (!$group) {
            return null;
        }

        return $group->load(['details', 'semesters']);
    }

    public function listGroups(array $attributes,  bool $export = false): array|Collection
    {
        $dbQuery = $this->model->select('groups.*', 'group_details.*')
            ->leftJoin('group_details', 'group_details.group_id', '=', 'groups.id');

        $this->applyAddonFilter($dbQuery, $attributes, [
            'id' => 'exact',
            'semester' => 'exact',
            'name' => 'like',
            'profile_id' => 'exact',
            'specialty_id' => 'exact',
            'edu_form' => 'exact',
            'level' => 'exact',
            'faculty_id' => 'exact',
            'education_profile_id' => 'exact',
            'created_at' => 'date',
            'updated_at' => 'date',
        ]);

        $this->applyAddonSorting($dbQuery, $attributes, [
            'createdAt' => 'created_at',
            'updatedAt' => 'updated_at',
        ]);

      if ($export) {
        return $dbQuery->get();
      }

        return $this->applyPagination($dbQuery, $attributes['limit'] ?? 20, 'groups.id');
    }

    public function showGroup(Group $group): Group
    {
        $group->load(['details', 'semesters']);
        $group->subgroups?->load('profiles:id');
        $group->profiles?->load('user');
        return $group;
    }

    public function storeGroup(array $attributes): array
    {
        try {
            DB::beginTransaction();

            $this->processCurriculumFileUpload($attributes);

            $group = $this->model->create($attributes);

            if (isset($attributes['details'])) {
                $groupDetailData = array_merge($attributes['details'], ['group_id' => $group->id]);
                $group->details()->create($groupDetailData);
            }

            $this->setSemesters($group, $attributes);
            $this->setSubgroups($group, $attributes);

            DB::commit();

            $group->load(['details', 'semesters', 'subgroups']);

            return [
                'group' => $group,
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateGroup(int $id, array $attributes): array
    {
        try {
            DB::beginTransaction();

            $group = $this->find($id);

            if (!$group) {
                return $this->getErrorMessage('error', 'Группа не найдена');
            }

            $this->processCurriculumFileUploadForUpdate($attributes, $group);

            $group->update($attributes);

            if (isset($attributes['details']) ) {
                $group->details->update($attributes['details']);
            } else {
                $groupDetailData = array_merge($attributes['details'], ['group_id' => $group->id]);
                $group->details()->create($groupDetailData);
            }

            $this->setSemesters($group, $attributes);
            $this->setSubgroups($group, $attributes);

            DB::commit();


            $group->load(['details', 'semesters', 'subgroups']);

            return [
                'group' => $group,
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function deleteGroup(int $id): bool
    {
        try {
            DB::beginTransaction();

            $group = $this->find($id);

            if (!$group) {
                return false;
            }

            $this->deleteGroupCurriculumFile($group);

            if ($group->details) {
                $group->details->delete();
            }

            $group->semesters()->delete();

            $group->subgroups->each(function ($subgroup) {
                $subgroup->profiles()->detach();
            });

            $group->subgroups()->delete();

            $group->delete();

            DB::commit();

            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            return false;
        }

    }

    public function searchForSelect2(string $needle = '', int $page = 1, int $limit = 15): array
    {
        $qb = $this->model->query()->select('id', 'name');

        if ($needle !== '') {
            $this->ciLike($qb, 'name', $needle);
        }

        $groups = $qb->orderBy('name')
            ->paginate($limit, ['*'], 'page', $page);

        return [
            'results' => $groups->map(fn($g) => [
                'id' => $g->id,
                'text' => $g->name,
            ]),
            'pagination' => ['more' => $groups->hasMorePages()],
        ];
    }

    protected function setSubgroups(Group $group, array $attributes): void
    {
        $group->load('subgroups');

        if (isset($attributes['subgroups'])) {
            $existSubgroupsIds = $group->subgroups->pluck('id')->toArray();
            $processedIds = [];
            foreach ($attributes['subgroups'] as $subgroupData) {
                if (!empty($subgroupData['id'])) {
                    $subgroup = $group->subgroups()->find($subgroupData['id']);
                    if ($subgroup) {
                        $subgroup->update($subgroupData);
                        if (isset($subgroupData['profile_ids'])) {
                            $subgroup->profiles()->sync($subgroupData['profile_ids']);
                        } else {
                            $subgroup->profiles()->detach();
                        }
                        $processedIds[] = $subgroupData['id'];
                    }
                } else {
                    $newSubgroup = $group->subgroups()->create($subgroupData);
                    $processedIds[] = $newSubgroup->id;
                    if (isset($subgroupData['profile_ids'])) {
                        $newSubgroup->profiles()->sync($subgroupData['profile_ids']);
                    }
                }
            }
            $subgroupsToDelete = array_diff($existSubgroupsIds, $processedIds);

            if (!empty($subgroupsToDelete)) {
                // Сначала открепляем профили, потом удаляем подгруппы
                $group->subgroups()
                    ->whereIn('id', $subgroupsToDelete)
                    ->get()
                    ->each(function ($subgroup) {
                        $subgroup->profiles()->detach();
                    });
                $group->subgroups()->whereIn('id', $subgroupsToDelete)->delete();
            }
        } else {
            // Сначала открепляем все профили от всех подгрупп
            $group->subgroups->each(function ($subgroup) {
                $subgroup->profiles()->detach();
            });
            $group->subgroups()->delete();
        }
    }

    protected function setSemesters(Group $group, array $attributes): void
    {
        $group->load('semesters');

        if (isset($attributes['semesters'])) {
            $existingSemesterIds = $group->semesters->pluck('id')->toArray();
            $processedIds = [];

            foreach ($attributes['semesters'] as $index => $semesterData) {
                if (empty($semesterData['number'])) {
                    continue;
                }

                if (!empty($semesterData['id'])) {
                    $group->semesters()->where('id', $semesterData['id'])->update($semesterData);
                    $processedIds[] = $semesterData['id'];
                } else {
                    $newSemester = $group->semesters()->create($semesterData);
                    $processedIds[] = $newSemester->id;
                }
            }

            $semestersToDelete = array_diff($existingSemesterIds, $processedIds);

            if (!empty($semestersToDelete)) {
                $group->semesters()->whereIn('id', $semestersToDelete)->delete();
            }

        } else {
            $group->semesters()->delete();
        }
    }

    private function processCurriculumFileUpload(array &$attributes): void
    {
        $uploadTypeField = 'curriculum_upload_type';
        $fileField = 'curriculum_file';
        $urlField = 'curriculum_url';
        $finalUrlField = 'curriculum_file_url';

        if (isset($attributes[$uploadTypeField]) && $attributes[$uploadTypeField] === 'file' && isset($attributes[$fileField])) {
            $attributes[$finalUrlField] = $this->addFile($attributes[$fileField], 'groups', isS3: false);
        } elseif (isset($attributes[$uploadTypeField]) && $attributes[$uploadTypeField] === 'url' && isset($attributes[$urlField]) && !empty($attributes[$urlField])) {
            $attributes[$finalUrlField] = $attributes[$urlField];
        } else {
            if (isset($attributes[$fileField])) {
                $attributes[$finalUrlField] = $this->addFile($attributes[$fileField], 'groups', isS3: false);
            } elseif (isset($attributes[$urlField]) && !empty($attributes[$urlField])) {
                $attributes[$finalUrlField] = $attributes[$urlField];
            }
        }

        unset($attributes[$fileField], $attributes[$uploadTypeField], $attributes[$urlField]);
    }

    private function processCurriculumFileUploadForUpdate(array &$attributes, Group $group): void
    {
        $uploadTypeField = 'curriculum_upload_type';
        $fileField = 'curriculum_file';
        $urlField = 'curriculum_url';
        $finalUrlField = 'curriculum_file_url';
        $modelUrlField = 'curriculum_file_url';

        if (isset($attributes[$uploadTypeField]) && $attributes[$uploadTypeField] === 'file') {
            if (isset($attributes[$fileField])) {
                if ($group->$modelUrlField && $this->isLocalFile($group->$modelUrlField)) {
                    $this->deleteFile($group->$modelUrlField, 'groups');
                }
                $attributes[$finalUrlField] = $this->addFile($attributes[$fileField], 'groups', isS3: false);
            } else {
                if ($group->$modelUrlField && $this->isLocalFile($group->$modelUrlField)) {
                    $attributes[$finalUrlField] = $group->$modelUrlField;
                } elseif ($group->$modelUrlField && !$this->isLocalFile($group->$modelUrlField)) {
                    unset($attributes[$finalUrlField]);
                }
            }
        } elseif (isset($attributes[$uploadTypeField]) && $attributes[$uploadTypeField] === 'url' && isset($attributes[$urlField]) && !empty($attributes[$urlField])) {
            if ($group->$modelUrlField && $this->isLocalFile($group->$modelUrlField)) {
                $this->deleteFile($group->$modelUrlField, 'groups');
            }
            $attributes[$finalUrlField] = $attributes[$urlField];
        } else {
            if (isset($attributes[$fileField])) {
                if ($group->$modelUrlField && $this->isLocalFile($group->$modelUrlField)) {
                    $this->deleteFile($group->$modelUrlField, 'groups');
                }
                $attributes[$finalUrlField] = $this->addFile($attributes[$fileField], 'groups', isS3: false);
            } elseif (isset($attributes[$urlField]) && !empty($attributes[$urlField])) {
                if ($group->$modelUrlField && $this->isLocalFile($group->$modelUrlField)) {
                    $this->deleteFile($group->$modelUrlField, 'groups');
                }
                $attributes[$finalUrlField] = $attributes[$urlField];
            }
        }

        unset($attributes[$fileField], $attributes[$uploadTypeField], $attributes[$urlField]);
    }

    private function deleteGroupCurriculumFile(Group $group): void
    {
        if ($group->curriculum_file_url && $this->isLocalFile($group->curriculum_file_url)) {
            $this->deleteFile($group->curriculum_file_url, 'groups');
        }
    }

    private function isLocalFile(string $url): bool
    {
        return str_contains($url, '/storage/') ||
               str_contains($url, config('app.url')) ||
               !str_starts_with($url, 'http');
    }

}
