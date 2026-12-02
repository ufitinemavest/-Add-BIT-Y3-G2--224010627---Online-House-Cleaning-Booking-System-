<?php
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function url(string $route = 'home/index', array $params = []): string
{
    $q = http_build_query(array_merge(['r' => $route], $params));
    return BASE_PATH . '/index.php?' . $q;
}

function asset(string $path): string
{
    return BASE_PATH . '/assets/' . ltrim($path, '/');
}

function redirect(string $route, array $params = []): void
{
    header('Location: ' . url($route, $params));
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'msg' => $message];
}

function get_flash(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

function old(string $key, $default = '')
{
    return $_SESSION['old'][$key] ?? $default;
}

function field_error(array $errors, string $field): string
{
    return isset($errors[$field]) ? '<span class="field-error">' . e($errors[$field]) . '</span>' : '';
}

function money($amount): string
{
    return 'RWF ' . number_format((float)$amount, 0);
}