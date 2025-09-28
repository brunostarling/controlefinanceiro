<?php

if (!function_exists('base_path')) {
    function base_path(string $path = ''): string
    {
        return rtrim(__DIR__ . '/../..' . ($path ? '/' . ltrim($path, '/') : ''), '/');
    }
}

if (!function_exists('view_path')) {
    function view_path(string $path = ''): string
    {
        return base_path('app/Views' . ($path ? '/' . ltrim($path, '/') : ''));
    }
}

if (!function_exists('config')) {
    function config(string $key, mixed $default = null): mixed
    {
        static $cache = [];
        if (!$cache) {
            $configDir = base_path('config');
            foreach (glob($configDir . '/*.php') as $file) {
                $name = basename($file, '.php');
                $cache[$name] = require $file;
            }
        }

        $segments = explode('.', $key);
        $value = $cache;
        foreach ($segments as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }

        return $value;
    }
}

if (!function_exists('redirect')) {
    function redirect(string $uri): void
    {
        header('Location: ' . $uri);
        exit;
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return '/assets/' . ltrim($path, '/');
    }
}
