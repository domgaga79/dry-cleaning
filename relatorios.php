<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
$pdo = db();
$inicio = $_GET['inicio'] ?? date('Y-m-01');
$fim = $_GET['fim'] ?? date('Y-m-d');
$stmt = $pdo->prepare('SELECT COUNT(*) qtd, COALESCE(SUM(total),0) total FROM ordens_servico WHERE DATE(created_at) BETWEEN ? AND ? AND status <> "cancelada"');
$stmt->execute([$inicio,$fim]);
$resumo = $stmt->fetch();
$stmt = $pdo->prepare('SELECT status, COUNT(*) qtd FROM ordens_servico WHERE DATE(created_at) BETWEEN ? AND ? GROUP BY status ORDER BY qtd DESC');
$stmt->execute([$inicio,$fim]);
$porStatus = $stmt->fetchAll();
$stmt = $pdo->prepare('SELECT s.nome, SUM(oi.quantidade) qtd, SUM(oi.total) total FROM ordem_itens oi JOIN servicos s ON s.id=oi.servico_id JOIN ordens_servico o ON o.id=oi.ordem_id WHERE DATE(o.created_at) BETWEEN ? AND ? AND o.status <> "cancelada" GROUP BY s.id ORDER BY total DESC LIMIT 10');
$stmt->execute([$inicio,$fim]);
$servicos = $stmt->fetchAll();
$stmt = $pdo->prepare('SELECT c.nome, COUNT(o.id) qtd, SUM(o.total) total FROM ordens_servico o JOIN clientes c ON c.id=o.cliente_id WHERE DATE(o.created_at) BETWEEN ? AND ? AND o.status <> "cancelada" GROUP BY c.id ORDER BY total DESC LIMIT 10');
$stmt->execute([$inicio,$fim]);
$clientes = $stmt->fetchAll();
$title = 'Relatórios';
$subtitle = 'Indicadores operacionais e comerciais';
include __DIR__ . '/includes/layout_top.php';
?>
<form class="card search-form" method="get" style="margin-bottom:18px"><strong>Período:</strong><input class="input" type="date" name="inicio" value="<?= e($inicio) ?>"><input class="input" type="date" name="fim" value="<?= e($fim) ?>"><button class="btn btn-light">Atualizar</button></form>
<section class="grid grid-3">
    <div class="card stat"><span class="icon">🧾</span><span class="num"><?= (int)$resumo['qtd'] ?></span><span class="label">OS emitidas</span></div>
    <div class="card stat"><span class="icon">💰</span><span class="num"><?= money($resumo['total']) ?></span><span class="label">Valor em OS</span></div>
    <div class="card stat"><span class="icon">📈</span><span class="num"><?= ((int)$resumo['qtd']>0) ? money($resumo['total']/$resumo['qtd']) : money(0) ?></span><span class="label">Ticket médio</span></div>
</section>
<section class="grid grid-3" style="margin-top:18px">
    <div class="card"><h2>OS por status</h2><div class="kpi-list"><?php foreach($porStatus as $s): ?><div class="kpi-line"><span><span class="badge <?= statusClass($s['status']) ?>"><?= e(statusLabel($s['status'])) ?></span></span><strong><?= (int)$s['qtd'] ?></strong></div><?php endforeach; ?><?php if(!$porStatus): ?><p class="muted">Sem dados.</p><?php endif; ?></div></div>
    <div class="card"><h2>Serviços mais vendidos</h2><div class="kpi-list"><?php foreach($servicos as $s): ?><div class="kpi-line"><span><?= e($s['nome']) ?><br><small class="muted"><?= (int)$s['qtd'] ?> un.</small></span><strong><?= money($s['total']) ?></strong></div><?php endforeach; ?><?php if(!$servicos): ?><p class="muted">Sem dados.</p><?php endif; ?></div></div>
    <div class="card"><h2>Clientes de maior valor</h2><div class="kpi-list"><?php foreach($clientes as $c): ?><div class="kpi-line"><span><?= e($c['nome']) ?><br><small class="muted"><?= (int)$c['qtd'] ?> OS</small></span><strong><?= money($c['total']) ?></strong></div><?php endforeach; ?><?php if(!$clientes): ?><p class="muted">Sem dados.</p><?php endif; ?></div></div>
</section>
<?php include __DIR__ . '/includes/layout_bottom.php'; ?>
