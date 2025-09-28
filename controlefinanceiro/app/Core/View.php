<?php

declare(strict_types=1);

namespace App\Core;

class View
{
    public static function render(string $view, array $data = []): string
    {
        $viewFile = view_path($view . '.php');
        if (!file_exists($viewFile)) {
            throw new \RuntimeException("View {$view} not found");
        }

        extract($data, EXTR_SKIP);

        ob_start();
        include $viewFile;
        return (string) ob_get_clean();
    }

    public static function renderLayout(string $view, array $data = []): string
    {
        $content = self::render($view, $data);
        $layout = $data['layout'] ?? 'layouts/main';
        return self::render($layout, array_merge($data, compact('content')));
    }
}
