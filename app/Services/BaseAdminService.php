<?php

namespace App\Services;

class BaseAdminService extends BaseService
{
    public function searchForSelect2(array $params): array
    {
        $search = $params['q'] ?? '';
        $page = $params['page'] ?? 1;
        $limit = $params['limit'] ?? 15;

        //return $this->searchSelect2($this->model::class, $search, $params);

        $nameField = 'name';

        $qb = $this->model->query()->select('id', $nameField);
        $qb->where($nameField, 'ILIKE', '%' . $search . '%');

        $types = $qb->orderBy($nameField)
            ->paginate($limit, ['*'], 'page', $page);

        return [
            'results' => $types->map(fn ($t) => [
                'id'   => $t->id,
                'text' => $t->$nameField,
            ]),
            'pagination' => ['more' => $types->hasMorePages()],
        ];
    }
}
