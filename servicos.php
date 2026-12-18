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
            trim($_POST['categoria'] ?? ''),
            brToDecimal($_POST['preco_base'] ?? '0'),
            (int)($_POST['prazo_dias'] ?? 2),
            trim($_POST['descricao'] ?? ''),
        ];
        if ($data[0] === '') {
            flash('danger', 'Informe o nome do serviço.');
        } elseif ($id > 0) {
            $stmt = $pdo->prepare('UPDATE servicos SET nome=?, categoria=?, preco_base=?, prazo_dias=?, descricao=?, updated_at=NOW() WHERE id=?');
            $stmt->execute([...$data, $id]);
            flash('success', 'Serviço atualizado.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO servicos (nome, categoria, preco_base, prazo_dias, descricao) VALUES (?,?,?,?,?)');
            $stmt->execute($data);
            flash('success', 'Serviço cadastrado.');
        }
    }
    if ($action === 'toggle') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('UPDATE servicos SET ativo = IF(ativo=1,0,1), updated_at=NOW() WHERE id=?');
        $stmt->execute([$id]);
        flash('success', 'Status do serviço alterado.');
    }
    redirect('servicos.php');
}
$editId = (int)($_GET['edit'] ?? 0);
$edit = null;
if ($editId) {
    $stmt = $pdo->prepare('SELECT * FROM servicos WHERE id=?');
    $stmt->execute([$editId]);
    $edit = $stmt->fetch();
}
$servicos = $pdo->query('SELECT * FROM servicos ORDER BY ativo DESC, categoria ASC, nome ASC')->fetchAll();
$title = 'Serviços';
$subtitle = 'Tabela de serviços, preços e prazos';
include __DIR__ . '/includes/layout_top.php';
?>
<section class="grid grid-3">
    <div class="card">
        <h2><?= $edit ? 'Editar serviço' : 'Novo serviço' ?></h2>
        <form method="post" class="form">
            <?= csrfInput() ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
            <div class="field"><label>Nome *</label><input class="input" name="nome" required value="<?= e($edit['nome'] ?? '') ?>" placeholder="Lavagem a seco"></div>
            <div class="field"><label>Categoria</label><input class="input" name="categoria" value="<?= e($edit['categoria'] ?? '') ?>" placeholder="Roupas, Tapetes, Cortinas..."></div>
            <div class="form-row">
                <div class="field"><label>Preço base</label><input class="input" data-money name="preco_base" value="<?= isset($edit['preco_base']) ? number_format((float)$edit['preco_base'],2,',','.') : '0,00' ?>"></div>
                <div class="field"><label>Prazo médio</label><input class="input" type="number" min="0" name="prazo_dias" value="<?= e((string)($edit['prazo_dias'] ?? 2)) ?>"></div>
            </div>
            <div class="field"><label>Descrição</label><textarea name="descricao"><?= e($edit['descricao'] ?? '') ?></textarea></div>
            <button class="btn btn-primary" type="submit">Salvar serviço</button>
            <?php if ($edit): ?><a class="btn btn-light" href="servicos.php">Cancelar edição</a><?php endif; ?>
        </form>
    </div>
    <div class="card" style="grid-column:span 2">
        <h2>Serviços cadastrados</h2>
        <p class="card-subtitle">Serviços inativos não aparecem na abertura de novas ordens.</p>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Serviço</th><th>Categoria</th><th>Preço</th><th>Prazo</th><th>Status</th><th>Ações</th></tr></thead>
                <tbody>
                <?php foreach ($servicos as $s): ?>
                    <tr>
                        <td><strong><?= e($s['nome']) ?></strong><br><span class="small muted"><?= e($s['descricao']) ?></span></td>
                        <td><?= e($s['categoria']) ?></td>
                        <td><?= money($s['preco_base']) ?></td>
                        <td><?= (int)$s['prazo_dias'] ?> dia(s)</td>
                        <td><span class="badge <?= $s['ativo'] ? 'badge-soft-success' : 'badge-soft-secondary' ?>"><?= $s['ativo'] ? 'Ativo' : 'Inativo' ?></span></td>
                        <td><div class="actions"><a class="btn btn-light btn-sm" href="servicos.php?edit=<?= (int)$s['id'] ?>">Editar</a><form method="post"><?= csrfInput() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$s['id'] ?>"><button class="btn btn-warning btn-sm" type="submit"><?= $s['ativo'] ? 'Inativar' : 'Ativar' ?></button></form></div></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$servicos): ?><tr><td colspan="6">Nenhum serviço cadastrado.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/layout_bottom.php'; ?>
