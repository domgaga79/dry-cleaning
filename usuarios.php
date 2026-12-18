<?php
require_once __DIR__ . '/includes/auth.php';
requireRole(['admin']);
checkCsrf();
$pdo = db();
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $perfil = $_POST['perfil'] ?? 'atendente';
        $senha = (string)($_POST['senha'] ?? '');
        if ($nome === '' || $email === '') {
            flash('danger','Informe nome e e-mail.');
        } elseif ($id > 0) {
            if ($senha !== '') {
                $stmt = $pdo->prepare('UPDATE usuarios SET nome=?, email=?, perfil=?, senha_hash=?, updated_at=NOW() WHERE id=?');
                $stmt->execute([$nome,$email,$perfil,password_hash($senha,PASSWORD_DEFAULT),$id]);
            } else {
                $stmt = $pdo->prepare('UPDATE usuarios SET nome=?, email=?, perfil=?, updated_at=NOW() WHERE id=?');
                $stmt->execute([$nome,$email,$perfil,$id]);
            }
            flash('success','Usuário atualizado.');
        } else {
            if ($senha === '') $senha = '123456';
            $stmt = $pdo->prepare('INSERT INTO usuarios (nome,email,perfil,senha_hash) VALUES (?,?,?,?)');
            $stmt->execute([$nome,$email,$perfil,password_hash($senha,PASSWORD_DEFAULT)]);
            flash('success','Usuário criado.');
        }
    }
    if ($action === 'toggle') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id === (int)currentUser()['id']) flash('warning','Você não pode inativar seu próprio usuário.');
        else { $pdo->prepare('UPDATE usuarios SET ativo=IF(ativo=1,0,1), updated_at=NOW() WHERE id=?')->execute([$id]); flash('success','Status alterado.'); }
    }
    redirect('usuarios.php');
}
$editId = (int)($_GET['edit'] ?? 0);
$edit = null;
if ($editId) { $stmt=$pdo->prepare('SELECT * FROM usuarios WHERE id=?'); $stmt->execute([$editId]); $edit=$stmt->fetch(); }
$usuarios = $pdo->query('SELECT * FROM usuarios ORDER BY ativo DESC, nome ASC')->fetchAll();
$title = 'Usuários';
$subtitle = 'Controle de acesso do sistema';
include __DIR__ . '/includes/layout_top.php';
?>
<section class="grid grid-3">
    <div class="card"><h2><?= $edit?'Editar usuário':'Novo usuário' ?></h2><form method="post" class="form"><?= csrfInput() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>"><div class="field"><label>Nome</label><input class="input" name="nome" required value="<?= e($edit['nome'] ?? '') ?>"></div><div class="field"><label>E-mail</label><input class="input" type="email" name="email" required value="<?= e($edit['email'] ?? '') ?>"></div><div class="field"><label>Perfil</label><select name="perfil"><option value="admin" <?= ($edit['perfil'] ?? '')==='admin'?'selected':'' ?>>Administrador</option><option value="atendente" <?= ($edit['perfil'] ?? '')==='atendente'?'selected':'' ?>>Atendente</option><option value="producao" <?= ($edit['perfil'] ?? '')==='producao'?'selected':'' ?>>Produção</option><option value="caixa" <?= ($edit['perfil'] ?? '')==='caixa'?'selected':'' ?>>Caixa</option></select></div><div class="field"><label>Senha <?= $edit?'nova':'' ?></label><input class="input" type="password" name="senha" placeholder="<?= $edit?'Deixe em branco para manter':'Senha inicial' ?>"></div><button class="btn btn-primary">Salvar</button><?php if($edit): ?><a class="btn btn-light" href="usuarios.php">Cancelar</a><?php endif; ?></form></div>
    <div class="card" style="grid-column:span 2"><h2>Usuários cadastrados</h2><div class="table-wrap"><table class="table"><thead><tr><th>Nome</th><th>E-mail</th><th>Perfil</th><th>Status</th><th>Ações</th></tr></thead><tbody><?php foreach($usuarios as $u): ?><tr><td><strong><?= e($u['nome']) ?></strong><br><span class="small muted">Último login: <?= dateTimeBR($u['ultimo_login']) ?></span></td><td><?= e($u['email']) ?></td><td><?= e($u['perfil']) ?></td><td><span class="badge <?= $u['ativo']?'badge-soft-success':'badge-soft-secondary' ?>"><?= $u['ativo']?'Ativo':'Inativo' ?></span></td><td><div class="actions"><a class="btn btn-light btn-sm" href="usuarios.php?edit=<?= (int)$u['id'] ?>">Editar</a><form method="post"><?= csrfInput() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>"><button class="btn btn-warning btn-sm"><?= $u['ativo']?'Inativar':'Ativar' ?></button></form></div></td></tr><?php endforeach; ?></tbody></table></div></div>
</section>
<?php include __DIR__ . '/includes/layout_bottom.php'; ?>
