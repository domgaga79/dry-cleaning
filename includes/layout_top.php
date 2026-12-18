<?php
require_once __DIR__ . '/auth.php';
requireLogin();
$empresaNome = getConfig('empresa_nome', 'DRY CLEANING');
$page = currentPage();
$user = currentUser();
$nav = [
    ['dashboard.php', '🏠', 'Dashboard'],
    ['clientes.php', '👥', 'Clientes'],
    ['servicos.php', '🧺', 'Serviços'],
    ['ordens.php', '🧾', 'Ordens de Serviço'],
    ['producao.php', '🏭', 'Produção'],
    ['financeiro.php', '💰', 'Financeiro'],
    ['relatorios.php', '📊', 'Relatórios'],
    ['usuarios.php', '🔐', 'Usuários'],
    ['configuracoes.php', '⚙️', 'Configurações'],
];
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? $empresaNome) ?></title>
    <meta name="theme-color" content="#0f766e">
    <link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="assets/css/style.css?v=1.0.0">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="dashboard.php" aria-label="Início">
            <span class="brand-icon">DC</span>
            <span>
                <strong><?= e($empresaNome) ?></strong>
                <small>Gestão de lavagem a seco</small>
            </span>
        </a>
        <nav class="nav-menu">
            <?php foreach ($nav as [$href, $icon, $label]): ?>
                <a class="nav-link <?= $page === $href ? 'active' : '' ?>" href="<?= e($href) ?>">
                    <span><?= $icon ?></span><b><?= e($label) ?></b>
                </a>
            <?php endforeach; ?>
        </nav>
    </aside>
    <main class="main-content">
        <header class="topbar">
            <div>
                <h1><?= e($title ?? $empresaNome) ?></h1>
                <p><?= e($subtitle ?? 'Controle operacional da lavanderia') ?></p>
            </div>
            <div class="topbar-actions">
                <a class="btn btn-primary" href="nova_os.php">+ Nova OS</a>
                <div class="user-pill">
                    <span><?= e($user['nome'] ?? 'Usuário') ?></span>
                    <small><?= e($user['perfil'] ?? '') ?></small>
                </div>
                <a class="btn btn-light" href="logout.php">Sair</a>
            </div>
        </header>

        <?php foreach (getFlashes() as $flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endforeach; ?>
