<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
checkCsrf();
$pdo = db();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $data = [
            trim($_POST['nome'] ?? ''),
            trim($_POST['telefone'] ?? ''),
            trim($_POST['email'] ?? ''),
            trim($_POST['documento'] ?? ''),
            trim($_POST['endereco'] ?? ''),
            trim($_POST['observacoes'] ?? ''),
        ];
        if ($data[0] === '') {
            flash('danger', 'Informe o nome do cliente.');
        } elseif ($id > 0) {
            $stmt = $pdo->prepare('UPDATE clientes SET nome=?, telefone=?, email=?, documento=?, endereco=?, observacoes=?, updated_at=NOW() WHERE id=?');
            $stmt->execute([...$data, $id]);
            flash('success', 'Cliente atualizado.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO clientes (nome, telefone, email, documento, endereco, observacoes) VALUES (?,?,?,?,?,?)');
            $stmt->execute($data);
            flash('success', 'Cliente cadastrado.');
        }
    }
    if ($action === 'toggle') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('UPDATE clientes SET ativo = IF(ativo=1,0,1), updated_at=NOW() WHERE id=?');
        $stmt->execute([$id]);
        flash('success', 'Status do cliente alterado.');
    }
    redirect('clientes.php');
}

$q = trim($_GET['q'] ?? '');
$editId = (int)($_GET['edit'] ?? 0);
$edit = null;
if ($editId) {
    $stmt = $pdo->prepare('SELECT * FROM clientes WHERE id=?');
    $stmt->execute([$editId]);
    $edit = $stmt->fetch();
}
$params = [];
$where = 'WHERE 1=1';
if ($q !== '') {
    $where .= ' AND (nome LIKE ? OR telefone LIKE ? OR documento LIKE ?)';
    $like = '%' . $q . '%';
    $params = [$like, $like, $like];
}
$stmt = $pdo->prepare("SELECT c.*, COUNT(o.id) AS total_os, COALESCE(SUM(o.total),0) AS valor_total FROM clientes c LEFT JOIN ordens_servico o ON o.cliente_id=c.id $where GROUP BY c.id ORDER BY c.nome ASC LIMIT 200");
$stmt->execute($params);
$clientes = $stmt->fetchAll();
$title = 'Clientes';
$subtitle = 'Cadastro, histórico e contato dos clientes';
include __DIR__ . '/includes/layout_top.php';
?>
<section class="grid grid-3">
    <div class="card" style="grid-column:span 1">
        <h2><?= $edit ? 'Editar cliente' : 'Novo cliente' ?></h2>
        <form method="post" class="form">
            <?= csrfInput() ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
            <div class="field"><label>Nome *</label><input class="input" name="nome" required value="<?= e($edit['nome'] ?? '') ?>"></div>
            <div class="field"><label>Telefone/WhatsApp</label><input class="input" name="telefone" value="<?= e($edit['telefone'] ?? '') ?>"></div>
            <div class="field"><label>E-mail</label><input class="input" type="email" name="email" value="<?= e($edit['email'] ?? '') ?>"></div>
            <div class="field"><label>CPF/CNPJ</label><input class="input" name="documento" value="<?= e($edit['documento'] ?? '') ?>"></div>
            <div class="field"><label>Endereço</label><textarea name="endereco"><?= e($edit['endereco'] ?? '') ?></textarea></div>
            <div class="field"><label>Observações</label><textarea name="observacoes"><?= e($edit['observacoes'] ?? '') ?></textarea></div>
            <button class="btn btn-primary" type="submit">Salvar cliente</button>
            <?php if ($edit): ?><a class="btn btn-light" href="clientes.php">Cancelar edição</a><?php endif; ?>
        </form>
    </div>
    <div class="card" style="grid-column:span 2">
        <div class="toolbar">
            <div><h2>Clientes cadastrados</h2><p class="card-subtitle">Use a busca para localizar por nome, telefone ou documento.</p></div>
            <form class="search-form" method="get">
                <input class="input" name="q" placeholder="Buscar cliente" value="<?= e($q) ?>">
                <button class="btn btn-light" type="submit">Buscar</button>
            </form>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Cliente</th><th>Contato</th><th>Histórico</th><th>Status</th><th>Ações</th></tr></thead>
                <tbody>
                <?php foreach ($clientes as $c): ?>
                    <tr>
                        <td><strong><?= e($c['nome']) ?></strong><br><span class="small muted"><?= e($c['documento']) ?></span></td>
                        <td><?= e($c['telefone']) ?><br><?= e($c['email']) ?></td>
                        <td><?= (int)$c['total_os'] ?> OS<br><span class="small muted"><?= money($c['valor_total']) ?></span></td>
                        <td><span class="badge <?= $c['ativo'] ? 'badge-soft-success' : 'badge-soft-secondary' ?>"><?= $c['ativo'] ? 'Ativo' : 'Inativo' ?></span></td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-light btn-sm" href="clientes.php?edit=<?= (int)$c['id'] ?>">Editar</a>
                                <a class="btn btn-info btn-sm" href="ordens.php?cliente_id=<?= (int)$c['id'] ?>">OS</a>
                                <?php if ($c['telefone']): ?><a class="btn btn-success btn-sm" target="_blank" href="<?= e(whatsappLink($c['telefone'], 'Olá, ' . $c['nome'] . '! Aqui é da DRY CLEANING.')) ?>">WhatsApp</a><?php endif; ?>
                                <form method="post">
                                    <?= csrfInput() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                    <button class="btn btn-warning btn-sm" type="submit"><?= $c['ativo'] ? 'Inativar' : 'Ativar' ?></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$clientes): ?><tr><td colspan="5">Nenhum cliente encontrado.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/layout_bottom.php'; ?>
