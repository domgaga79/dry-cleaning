<?php
require_once __DIR__ . '/helpers.php';

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function isLogged(): bool
{
    return !empty($_SESSION['user']);
}

function requireLogin(): void
{
    if (!isLogged()) {
        redirect('login.php');
    }
}

function requireRole(array $roles): void
{
    requireLogin();
    $user = currentUser();
    if (!$user || !in_array($user['perfil'], $roles, true)) {
        http_response_code(403);
        exit('Acesso negado para o seu perfil.');
    }
}

function tryLogin(string $email, string $senha): bool
{
    $stmt = db()->prepare('SELECT * FROM usuarios WHERE email = ? AND ativo = 1 LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if (!$user || !password_verify($senha, $user['senha_hash'])) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int)$user['id'],
        'nome' => $user['nome'],
        'email' => $user['email'],
        'perfil' => $user['perfil'],
    ];

    $stmt = db()->prepare('UPDATE usuarios SET ultimo_login = NOW() WHERE id = ?');
    $stmt->execute([$user['id']]);
    return true;
}
