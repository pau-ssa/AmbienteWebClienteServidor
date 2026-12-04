<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function route_url(string $action, array $params = []): string
{
    return 'index.php?' . http_build_query(array_merge(['ajax' => 1, 'action' => $action], $params));
}

function date_label(string $date): string
{
    return date('d/m/Y', strtotime($date) ?: time());
}

function today(): string
{
    return date('Y-m-d');
}

function valid_date(string $date): bool
{
    $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    return $parsed !== false && $parsed->format('Y-m-d') === $date;
}

function date_input(mixed $date): string
{
    if (!is_string($date)) {
        throw new App\Core\HttpError(422, 'La fecha enviada debe ser texto.');
    }
    $date = trim($date);
    if (!valid_date($date)) {
        throw new App\Core\HttpError(422, 'La fecha no tiene un formato valido.');
    }
    return $date;
}

function post_text(string $key): string
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value)) {
        throw new App\Core\HttpError(422, 'El campo ' . $key . ' debe ser texto.');
    }
    return trim($value);
}
