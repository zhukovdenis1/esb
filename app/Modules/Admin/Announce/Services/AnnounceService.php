<?php

namespace App\Modules\Admin\Announce\Services;

use App\Models\Announce;
use App\Modules\Admin\Announce\Interfaces\DataTransfer\AnnounceTypeServiceInterface;
use App\Modules\Admin\Dictionary\Services\AnnounceTypeService;
use App\Models\Group;
use App\Services\BaseAdminService;
use App\Traits\QueryFilterTrait;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

class AnnounceService extends BaseAdminService
{
    use QueryFilterTrait;

    public AnnounceTypeServiceInterface $announceTypeService;

    public function __construct(Announce $announce)
    {
        $this->setModel($announce);
        $this->announceTypeService = app(AnnounceTypeService::class);
    }

    public function create(array $attributes): Announce
    {
        $announce = $this->model->fill($attributes);
        $announce->author()->associate($attributes['author_profile_id']);
        $announce->type()->associate($attributes['announce_type_id']);
        $announce->save();

        $announce->groups()->sync($attributes['group_ids'] ?? []);

        return $announce->refresh();
    }

    public function findAnnounceById(int $id): array
    {
        $announce = $this->find($id)->load(['groups', 'author.user', 'type']);

        $data = $announce->toArray();
        $data['group_ids'] = $announce->groups->pluck('id')->toArray();

        $user = optional($announce->author->user);
        $data['author_name'] = trim("{$user->last_name} {$user->first_name}");

        return $data;
    }

    public function updateAnnounce(array $attributes, int $id): Announce
    {
        $announce = $this->find($id);
        $announce->update($attributes);
        $announce->type()->associate(
            $this->announceTypeService->findAnnounceTypeById($attributes['announce_type_id'])
        );
        $announce->save();

        $announce->groups()->sync($attributes['group_ids'] ?? []);

        return $announce->refresh();
    }

    /**
     * @param int $id
     * @return mixed
     */
    public function destroy(int $id): bool
    {
        $announce = $this->find($id);

        $announce->groups()->detach();
        $announce->readers()->detach();

        return $announce->delete();
    }

    public function listAnnounces(array $attributes, bool $export = false): array|Collection
    {
        $dbQuery = $this->model->select('announces.*')
            ->leftJoin('profiles as p', 'p.id', '=', 'announces.profile_id')
            ->leftJoin('users as u', 'u.id', '=', 'p.user_id')
            ->leftJoin('announce_types as at', 'at.id', '=', 'announces.announce_type_id');

        if (array_key_exists('id', $attributes)) {
            $this->applyLikeFilter($dbQuery, 'announces.id', $attributes['id']);
        }

        if (array_key_exists('title', $attributes)) {
            $this->applyLikeFilter($dbQuery, 'title', $attributes['title']);
        }

        if (array_key_exists('author_name', $attributes)) {
            $nameColumns = ['first_name', 'last_name', 'middle_name'];
            $this->applySearchFilter($dbQuery, $attributes['author_name'], $nameColumns, 'u');
        }

        if (array_key_exists('type', $attributes)) {
            $this->applyLikeFilter($dbQuery, 'at.name', $attributes['type']);
        }

        if (array_key_exists('is_visible', $attributes)) {
            $this->applyBooleanFilter($dbQuery, 'is_visible', $attributes['is_visible']);
        }

        if (array_key_exists('sort_by', $attributes)) {
            $sortMappings = [
                'id' => 'announces.id',
                'title' => 'announces.title',
                'authorName' => 'u.last_name',
                'type' => 'at.name',
                'isVisible' => 'announces.is_visible',
                'createdAt' => 'announces.created_at',
            ];
            $sortBy = $attributes['sort_by'];
            $sortDir = $attributes['sort_dir'] ?? 'asc';
            $this->applySorting($dbQuery, $sortBy, $sortDir, $sortMappings);
        }

        if ($export) {
            return $dbQuery->get();
        }

        return $this->applyPagination($dbQuery, $attributes['limit'] ?? 20, 'announces.created_at');
    }

    /**
     * @param array $attrs
     * @return array
     */
    public function searchGroups(array $attrs): array
    {
        $q = $attrs['q'] ?? null;

        return $this->searchSelect2(
            Group::class,
            $q,
            [
                'searchCallback' => fn(Builder $qb, $needle) => $needle ? $this->ciLike($qb, 'name', $needle) : $qb,

                'orderBy' => [['name', 'asc']],
            ]
        );
    }

}
