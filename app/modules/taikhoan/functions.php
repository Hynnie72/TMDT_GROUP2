<?php
// STUB (TV3): tạm thời cho mọi người vào, PHẢI thay trước khi demo
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function current_role(): ?string
{
    $user = current_user();
    return isset($user['role']) ? (string) $user['role'] : null;
}

function require_role(string ...$roles): void {}

function log_action(string $action, string $detail = ''): void {}
