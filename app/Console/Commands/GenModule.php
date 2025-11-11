<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;

class GenModule extends Command
{
    protected $signature = 'make:gen-module';
    protected $description = 'Generate a new module from template';

    protected Filesystem $filesystem;

    public function __construct(Filesystem $filesystem)
    {
        parent::__construct();
        $this->filesystem = $filesystem;
    }

    public function handle()
    {
        $moduleFolderName = $this->ask('Название папки модуля (например: SimpleExample)');
        $moduleName = $this->ask('Название модуля (например: SimpleExample)');
        $modulePluralName = $this->ask('Название модуля во множественном числе (например: SimpleExamples)');

        $this->info("Генерация модуля {$moduleFolderName}...");

        $folderName = 'Admin';

        $templatePath = app_path('Modules/' . $folderName . '/SimpleExampleTemplate');
        $targetPath = app_path("Modules/{$folderName}/{$moduleFolderName}");

        // Создаем целевую папку если не существует
        if (!$this->filesystem->exists($targetPath)) {
            $this->filesystem->makeDirectory($targetPath, 0755, true);
            $this->info("Создана папка: {$targetPath}");
        } else {
            $this->info("Папка {$targetPath} уже существует, продолжаем...");
        }

        $replacements = [
            'SimpleExampleTemplate' => $moduleFolderName,

            'simple-examples' => $this->toKebabCase($modulePluralName),
            'simple_examples' => $this->toSnakeCase($modulePluralName),
            'simpleExamples' => $this->toCamelCase($modulePluralName),
            'SimpleExamples' => $this->toStudlyCase($modulePluralName),

            'simple-example' => $this->toKebabCase($moduleName),
            'simple_example' => $this->toSnakeCase($moduleName),
            'simpleExample' => $this->toCamelCase($moduleName),
            'SimpleExample' => $this->toStudlyCase($moduleName),




        ];

        $this->copyAndTransformDirectory($templatePath, $targetPath, $replacements);

        $this->info("Модуль {$moduleFolderName} успешно обработан!");
        return 0;
    }

    protected function copyAndTransformDirectory(string $source, string $destination, array $replacements)
    {
        $items = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($source, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($items as $item) {
            $relativePath = str_replace($source . DIRECTORY_SEPARATOR, '', $item->getPathname());

            // Transform file/directory names
            $transformedRelativePath = $this->transformString($relativePath, $replacements);
            $targetPath = $destination . DIRECTORY_SEPARATOR . $transformedRelativePath;

            if ($item->isDir()) {
                // Создаем директорию если не существует
                if (!$this->filesystem->exists($targetPath)) {
                    $this->filesystem->makeDirectory($targetPath, 0755, true);
                    $this->info("Создана папка: {$targetPath}");
                }
                continue;
            }

            // Для файлов: пропускаем если уже существует
            if ($this->filesystem->exists($targetPath)) {
                $this->warn("Файл уже существует, пропускаем: {$targetPath}");
                continue;
            }

            // Создаем директорию для файла если нужно
            $targetDir = dirname($targetPath);
            if (!$this->filesystem->exists($targetDir)) {
                $this->filesystem->makeDirectory($targetDir, 0755, true);
            }

            // Преобразуем и копируем файл
            $content = $this->filesystem->get($item->getPathname());
            $transformedContent = $this->transformString($content, $replacements);
            $this->filesystem->put($targetPath, $transformedContent);
            $this->info("Создан файл: {$targetPath}");
        }
    }

    protected function transformString(string $string, array $replacements): string
    {
        foreach ($replacements as $search => $replace) {
            $string = str_replace($search, $replace, $string);
        }
        return $string;
    }

    protected function toStudlyCase(string $value): string
    {
        return Str::studly($value);
    }

    protected function toCamelCase(string $value): string
    {
        return Str::camel($value);
    }

    protected function toSnakeCase(string $value): string
    {
        return Str::snake($value);
    }

    protected function toKebabCase(string $value): string
    {
        return Str::kebab($value);
    }
}
