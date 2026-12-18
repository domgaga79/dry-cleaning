<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
$pdo = db();
$inicio = $_GET['inicio'] ?? date('Y-m-01');
$fim = $_GET['fim'] ?? date('Y-m-d');
$stmt = $pdo->prepare('SELECT p.*, o.numero, c.nome AS cliente_nome FROM pagamentos p JOIN ordens_servico o ON o.id=p.ordem_id JOIN clientes c ON c.id=o.cliente_id WHERE DATE(p.data_pagamento) BETWEEN ? AND ? ORDER BY p.data_pagamento DESC');
$stmt->execute([$inicio, $fim]);
$pagamentos = $stmt->fetchAll();
$totalRecebido = array_sum(array_map(fn($p)=>(float)$p['valor'], $pagamentos));
$stmt = $pdo->query("SELECT o.*, c.nome AS cliente_nome FROM ordens_servico o JOIN clientes c ON c.id=o.cliente_id WHERE o.status_pagamento <> 'pago' AND o.status <> 'cancelada' ORDER BY o.previsao_entrega ASC LIMIT 100");
$abertos = $stmt->fetchAll();
$saldoAberto = array_sum(array_map(fn($o)=>max(0,(float)$o['total']-(float)$o['valor_pago']), $abertos));
$title = 'Financeiro';
$subtitle = 'Recebimentos, pagamentos parciais e valores em aberto';
include __DIR__ . '/includes/layout_top.php';
?>
<section class="grid grid-3">
    <div class="card stat"><span class="icon">💵</span><span class="num"><?= money($totalRecebido) ?></span><span class="label">Recebido no período</span></div>
    <div class="card stat"><span class="icon">🧾</span><span class="num"><?= count($pagamentos) ?></span><span class="label">Pagamentos registrados</span></div>
    <div class="card stat"><span class="icon">⚠️</span><span class="num"><?= money($saldoAberto) ?></span><span class="label">Saldo em aberto</span></div>
</section>
<section class="grid grid-2" style="margin-top:18px">
    <div class="card">
        <div class="toolbar"><div><h2>Recebimentos</h2><p class="card-subtitle">Filtre por período para fechamento.</p></div></div>
        <form method="get" class="search-form" style="margin-bottom:14px"><input class="input" type="date" name="inicio" value="<?= e($inicio) ?>"><input class="input" type="date" name="fim" value="<?= e($fim) ?>"><button class="btn btn-light">Filtrar</button></form>
        <div class="table-wrap"><table class="table"><thead><tr><th>Data</th><th>OS</th><th>Cliente</th><th>Forma</th><th>Valor</th></tr></thead><tbody><?php foreach($pagamentos as $p): ?><tr><td><?= dateTimeBR($p['data_pagamento']) ?></td><td><a href="ordem.php?id=<?= (int)$p['ordem_id'] ?>"><strong><?= e($p['numero']) ?></strong></a></td><td><?= e($p['cliente_nome']) ?></td><td><?= e($p['forma_pagamento']) ?></td><td><strong><?= money($p['valor']) ?></strong></td></tr><?php endforeach; ?><?php if(!$pagamentos): ?><tr><td colspan="5">Nenhum recebimento no período.</td></tr><?php endif; ?></tbody></table></div>
    </div>
    <div class="card">
        <h2>Valores em aberto</h2><p class="card-subtitle">OS com saldo pendente.</p>
        <div class="table-wrap"><table class="table"><thead><tr><th>OS</th><th>Cliente</th><th>Status</th><th>Saldo</th><th>Ação</th></tr></thead><tbody><?php foreach($abertos as $o): ?><tr><td><strong><?= e($o['numero']) ?></strong></td><td><?= e($o['cliente_nome']) ?></td><td><span class="badge <?= statusClass($o['status']) ?>"><?= e(statusLabel($o['status'])) ?></span></td><td><strong><?= money(max(0,$o['total']-$o['valor_pago'])) ?></strong></td><td><a class="btn btn-light btn-sm" href="ordem.php?id=<?= (int)$o['id'] ?>">Receber</a></td></tr><?php endforeach; ?><?php if(!$abertos): ?><tr><td colspan="5">Nenhuma pendência financeira.</td></tr><?php endif; ?></tbody></table></div>
    </div>
</section>
<?php include __DIR__ . '/includes/layout_bottom.php'; ?>
