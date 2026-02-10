<?php

namespace App\Services;

use Illuminate\Support\Facades\File;

class TemplateManager
{
    protected static string $basePath = 'resources/views/pdf-templates';

    public static function all(): array
    {
        $path = resource_path('views/pdf-templates');

        \File::ensureDirectoryExists($path);

        $folders = \File::directories($path);

        return array_map(fn($dir) => basename($dir), $folders);
    }

    public static function load(string $template): array
    {
        $path = resource_path(
            'views/pdf-templates/'.$template.'/config.json'
        );

        if (!\File::exists($path)) {
            throw new \Exception("Template not found");
        }

        return json_decode(file_get_contents($path), true);
    }

    public static function view(string $template): string
    {
        return 'pdf-templates.'.$template.'.template';
    }
}
