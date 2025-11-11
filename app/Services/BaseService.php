<?php

namespace App\Services;

use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;

class BaseService
{
    /**
     * References model.
     */
    protected Model $model;

    /**
     * Store a newly created resource in storage.
     *
     * @param Model $model
     */
    public function setModel(Model $model): void
    {
        $this->model = $model;
    }

    public function create(array $attributes)
    {
        $model = $this->model;

        $model->fill($attributes);
        $model->save();
        $model->refresh();

        return $model;
    }

    public function update(array $attributes, Model|int $model)
    {
        $model = is_object($model) ? $model : $this->find($model);
        $model->update($attributes);
        $model->refresh();

        return $model;
    }

    public function find(int $id): mixed
    {
        return $this->model->find($id);
    }

    public function destroy(int $id): mixed
    {
        return $this->find($id)->delete();
    }

    public function getErrorMessage(string $key, string $message): array
    {
        return [
            'errors' => [
                $key => [
                    $message
                ]
            ]
        ];
    }

    public function deleteFile($url, string $folderName, bool $hasThumb = false): bool
    {
        if ($url !== null) {
            $deleteFileName = explode('/', $url);
            $deleteFileName = $deleteFileName[count($deleteFileName) - 1];
            Storage::disk('yandexCloud')->delete($folderName . '/' . $deleteFileName);

            return true;
        }

        return false;
    }

    public function addFile(
        UploadedFile $file,
        string $folderName,
        string $customFileName = '',
        bool $isS3 = true
    ): string {
        $diskName = $isS3 ? 'yandexCloud' : 'public';
        $baseUrl  = $isS3
            ? rtrim(config('inStudy.yandex_s3_url'), '/')
            : rtrim(config('app.url'), '/') . '/storage';

        $originalBase = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $baseName     = $customFileName !== '' ? $customFileName : $originalBase;

        $uniquePrefix = Str::uuid()->toString();
        $extension    = $file->getClientOriginalExtension();
        $fileName     = "{$uniquePrefix}_{$baseName}.{$extension}";

        Storage::disk($diskName)->putFileAs($folderName, $file, $fileName);

        return "{$baseUrl}/" . ltrim($folderName, '/') . "/{$fileName}";
    }

    public function storeImage(array $attributes, string $folderName): array
    {
        $path = 'instudy-dev/admin/' . $folderName . '/images';

        try {
            $imageUrl = $this->addFile($attributes['image'], $path, isS3: false);

            return ['url' => $imageUrl, 'success' => true];
        } catch (Exception $e) {
            return ['errors' => ['image' => 'Ошибка загрузки изображения: ' . $e->getMessage()]];
        }
    }

    /**
     * @param string $modelClass
     * @param string|null $q
     * @param array $opts
     * @return array
     */
    public function searchSelect2(
        string  $modelClass,
        ?string $q = null,
        array   $opts = []
    ): array
    {
        $defaults = [
            'with' => [],
            'searchColumns' => ['name'],
            'orderBy' => ['name'],
            'limit' => 5,
            'selectFields' => null,
            'searchCallback' => null,
            'formatCallback' => null,
        ];
        $opts = array_merge($defaults, $opts);

        $query = $modelClass::query();

        if (!empty($opts['with'])) {
            $query->with($opts['with']);
        }

        if ($opts['searchCallback'] instanceof \Closure) {
            $query = ($opts['searchCallback'])($query, $q);
        } elseif ($q !== null && $q !== '') {
            $query->where(function (Builder $qb) use ($opts, $q) {
                foreach ($opts['searchColumns'] as $col) {
                    $qb->orWhere($col, 'like', "%{$q}%");
                }
            });
        }

        foreach ((array)$opts['orderBy'] as $order) {
            if (is_array($order)) {
                $query->orderBy(...$order);
            } else {
                $query->orderBy($order);
            }
        }

        $query->limit($opts['limit']);

        if (is_array($opts['selectFields'])) {
            $query->select($opts['selectFields']);
        }

        $items = $query->get();

        $formatter = $opts['formatCallback'] instanceof \Closure
            ? $opts['formatCallback']
            : function (Model $m) {
                return [
                    'id' => $m->getKey(),
                    'text' => $m->name ?? (string)$m->getKey(),
                ];
            };

        return $items->map(fn($m) => $formatter($m))->toArray();
    }

    /**
     * Универсальный метод импорта из Excel файла
     *
     * @param array $attributes - должен содержать 'file' - UploadedFile
     * @return array
     */
    public function importFromExcel(array $attributes): array
    {
        try {
            if (!isset($attributes['file']) || !$attributes['file'] instanceof UploadedFile) {
                return [
                    'created' => 0,
                    'skipped' => 0,
                    'errors' => ['Файл не предоставлен или имеет неверный формат'],
                ];
            }

            $file = $attributes['file'];

            // Проверяем расширение файла
            $allowedExtensions = ['xlsx', 'xls'];
            $fileExtension = strtolower($file->getClientOriginalExtension());

            if (!in_array($fileExtension, $allowedExtensions)) {
                return [
                    'created' => 0,
                    'skipped' => 0,
                    'errors' => ['Неподдерживаемый формат файла. Поддерживаются только .xlsx и .xls'],
                ];
            }

            // Загружаем Excel файл
            $spreadsheet = IOFactory::load($file->getPathname());

            // Проверяем, есть ли метод импорта в дочернем классе
            if (!method_exists($this, 'processImport')) {
                return [
                    'created' => 0,
                    'skipped' => 0,
                    'errors' => ['Метод импорта не реализован для данного сервиса'],
                ];
            }

            // Вызываем метод импорта дочернего класса
            return $this->processImport($spreadsheet);

        } catch (Exception $e) {
            return [
                'created' => 0,
                'skipped' => 0,
                'errors' => ["Ошибка при обработке файла: {$e->getMessage()}"],
            ];
        }
    }

    /**
     * Хелпер для парсинга даты из Excel
     */
    protected function parseExcelDate($value): ?string
    {
        if (empty($value)) return null;

        try {
            if (is_numeric($value)) {
                $date = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value);
                return $date->format('Y-m-d');
            }

            $date = new \DateTime($value);
            return $date->format('Y-m-d');
        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * Хелпер для получения данных с листа Excel
     */
    protected function parseExcelSheet($sheet, array $columnMapping, int $startRow = 2): array
    {
        $data = [];
        $highestRow = $sheet->getHighestRow();

        for ($row = $startRow; $row <= $highestRow; $row++) {
            $rowData = [];
            $hasData = false;

            foreach ($columnMapping as $key => $column) {
                $value = trim($sheet->getCell("{$column}{$row}")->getCalculatedValue() ?? '');
                $rowData[$key] = $value;

                if (!empty($value)) {
                    $hasData = true;
                }
            }

            if ($hasData) {
                $data[] = $rowData;
            }
        }

        return $data;
    }
}
