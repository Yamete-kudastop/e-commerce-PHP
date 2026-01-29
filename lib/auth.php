<?php
declare(strict_types=1);

function auth_user(): ?array
{
    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    $stmt = db()->prepare("SELECT id, name, email, role FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    return $user ?: null;
}

function login_user(int $userId): void
{
    $_SESSION['user_id'] = $userId;
}

function logout_user(): void
{
    unset($_SESSION['user_id']);
}

function require_login(string $redirectTo): void
{
    if (!auth_user()) {
        redirect($redirectTo);
    }
}

function require_admin(string $redirectTo): void
{
    $user = auth_user();
    if (!$user || $user['role'] !== 'admin') {
        redirect($redirectTo);
    }
}
