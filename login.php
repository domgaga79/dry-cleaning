<?php
// Credenciais publicas de exemplo: somente no ambiente de demonstracao.
$bacuriDemo = getenv('BACURI_DEMO') === '1';
$demoEmail = $bacuriDemo ? 'admin@drycleaning.local' : '';
$demoPass = $bacuriDemo ? 'admin123' : '';
require_once __DIR__ . '/includes/auth.php';
if (isLogged()) redirect('dashboard.php');
$erro = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    checkCsrf();
    $email = trim($_POST['email'] ?? '');
    $senha = (string)($_POST['senha'] ?? '');
    if (tryLogin($email, $senha)) {
        redirect('dashboard.php');
    }
    $erro = 'E-mail ou senha inválidos.';
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | DRY CLEANING</title>
    <link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="assets/css/style.css?v=1.0.0">
</head>
<body class="login-page">
    <main class="login-card">
        <div class="login-brand">
            <span class="brand-icon">DC</span>
            <h1>DRY CLEANING</h1>
            <p>Gestão de lavagem a seco e ordens de serviço</p>
        </div>
        <?php if ($erro): ?><div class="alert alert-danger"><?= e($erro) ?></div><?php endif; ?>
        <form method="post" class="form">
            <?= csrfInput() ?>
            <div class="field">
                <label>E-mail</label>
                <input class="input" type="email" name="email" required autofocus value="<?= htmlspecialchars($demoEmail, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="field">
                <label>Senha</label>
                <input class="input" type="password" name="senha" required placeholder="Sua senha" value="<?= htmlspecialchars($demoPass, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <button class="btn btn-primary btn-block" type="submit">Entrar</button>
                <?php if ($bacuriDemo): ?>
            <div style="margin-top:16px;font-size:.85rem;line-height:1.5" role="note">
                <strong>Acesso de demonstração</strong><br>
                E-mail: <code><?= htmlspecialchars($demoEmail, ENT_QUOTES, 'UTF-8') ?></code><br>
                Senha: <code><?= htmlspecialchars($demoPass, ENT_QUOTES, 'UTF-8') ?></code>
            </div>
        <?php endif; ?>
    </form>
    </main>
</body>
</html>
