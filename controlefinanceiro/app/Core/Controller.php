<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function view(string $view, array $data = []): string
    {
        return View::renderLayout($view, $data);
    }

    protected function redirect(string $uri): void
    {
        redirect($uri);
    }
}
