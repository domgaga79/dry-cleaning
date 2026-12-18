<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
checkCsrf();
$pdo = db();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $novo = $_POST['status'] ?? '';
    if ($id > 0 && array_key_exists($novo, statusOs())) {
        $stmt = $pdo->prepare("UPDATE ordens_servico SET status=?, data_entrega = IF(? = 'entregue', COALESCE(data_entrega,NOW()), data_entrega), updated_at=NOW() WHERE id=?");
        $stmt->execute([$novo, $novo, $id]);
        $pdo->prepare('INSERT INTO os_movimentos (ordem_id, usuario_id, status, observacao) VALUES (?,?,?,?)')->execute([$id, currentUser()['id'], $novo, 'Atualizado pelo painel de produção']);
        flash('success', 'Status da OS atualizado.');
    } else {
        flash('danger', 'Não foi possível atualizar o status.');
    }
    redirect('producao.php');
}

$fluxo = ['recebida','analise','lavagem','secagem','passadoria','pronta'];
$placeholders = implode(',', array_fill(0, count($fluxo), '?'));
$stmt = $pdo->prepare("SELECT o.*, c.nome AS cliente_nome, c.telefone, COUNT(oi.id) AS itens FROM ordens_servico o JOIN clientes c ON c.id=o.cliente_id LEFT JOIN ordem_itens oi ON oi.ordem_id=o.id WHERE o.status IN ($placeholders) GROUP BY o.id ORDER BY FIELD(o.status,'recebida','analise','lavagem','secagem','passadoria','pronta'), o.previsao_entrega ASC, o.id ASC");
$stmt->execute($fluxo);
$ordens = $stmt->fetchAll();
$porStatus = [];
foreach ($fluxo as $s) $porStatus[$s] = [];
foreach ($ordens as $os) $porStatus[$os['status']][] = $os;
$title = 'Produção';
$subtitle = 'Painel para acompanhar as etapas internas das peças';
include __DIR__ . '/includes/layout_top.php';
?>
<section class="grid grid-3">
    <?php foreach ($fluxo as $status): ?>
        <div class="card">
            <div class="toolbar">
                <div>
                    <h2><?= e(statusLabel($status)) ?></h2>
                    <p class="card-subtitle"><?= count($porStatus[$status]) ?> OS nesta etapa</p>
                </div>
                <span class="badge <?= statusClass($status) ?>"><?= count($porStatus[$status]) ?></span>
            </div>
            <div class="grid">
                <?php foreach ($porStatus[$status] as $os): ?>
                    <article class="work-card">
                        <strong><a href="ordem.php?id=<?= (int)$os['id'] ?>"><?= e($os['numero']) ?></a></strong><br>
                        <span><?= e($os['cliente_nome']) ?></span><br>
                        <span class="small muted"><?= (int)$os['itens'] ?> item(ns) • Entrega: <?= dateBR($os['previsao_entrega']) ?></span>
                        <form method="post" class="form" style="margin-top:10px">
                            <?= csrfInput() ?>
                            <input type="hidden" name="id" value="<?= (int)$os['id'] ?>">
                            <select name="status">
                                <?php foreach (statusOs() as $k => $v): ?>
                                    <option value="<?= e($k) ?>" <?= $k===$os['status']?'selected':'' ?>><?= e($v) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="actions">
                                <button class="btn btn-primary btn-sm" type="submit">Atualizar</button>
                                <a class="btn btn-light btn-sm" href="os_pdf.php?id=<?= (int)$os['id'] ?>" target="_blank">PDF</a>
                            </div>
                        </form>
                    </article>
                <?php endforeach; ?>
                <?php if (!$porStatus[$status]): ?><p class="muted">Nenhuma OS nesta etapa.</p><?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</section>
<?php include __DIR__ . '/includes/layout_bottom.php'; ?>
