<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
$title = 'Dashboard';
$subtitle = 'Resumo operacional da DRY CLEANING';
$pdo = db();
$today = date('Y-m-d');
$stats = [
    'clientes' => (int)$pdo->query('SELECT COUNT(*) FROM clientes WHERE ativo=1')->fetchColumn(),
    'os_abertas' => (int)$pdo->query("SELECT COUNT(*) FROM ordens_servico WHERE status NOT IN ('entregue','cancelada')")->fetchColumn(),
    'prontas' => (int)$pdo->query("SELECT COUNT(*) FROM ordens_servico WHERE status='pronta'")->fetchColumn(),
    'atrasadas' => (int)$pdo->query("SELECT COUNT(*) FROM ordens_servico WHERE status NOT IN ('entregue','cancelada') AND previsao_entrega < CURDATE()")->fetchColumn(),
];
$stmt = $pdo->prepare("SELECT COALESCE(SUM(valor),0) FROM pagamentos WHERE DATE(data_pagamento)=?");
$stmt->execute([$today]);
$recebidoHoje = (float)$stmt->fetchColumn();
$stmt = $pdo->query("SELECT o.*, c.nome AS cliente_nome, c.telefone FROM ordens_servico o JOIN clientes c ON c.id=o.cliente_id WHERE o.status NOT IN ('entregue','cancelada') ORDER BY o.previsao_entrega ASC, o.id DESC LIMIT 8");
$ordens = $stmt->fetchAll();
include __DIR__ . '/includes/layout_top.php';
?>
<section class="grid grid-4">
    <div class="card stat"><span class="icon">👥</span><span class="num"><?= $stats['clientes'] ?></span><span class="label">Clientes ativos</span></div>
    <div class="card stat"><span class="icon">🧾</span><span class="num"><?= $stats['os_abertas'] ?></span><span class="label">OS abertas</span></div>
    <div class="card stat"><span class="icon">✅</span><span class="num"><?= $stats['prontas'] ?></span><span class="label">Prontas para retirada</span></div>
    <div class="card stat"><span class="icon">💰</span><span class="num"><?= money($recebidoHoje) ?></span><span class="label">Recebido hoje</span></div>
</section>

<section class="grid grid-2 dashboard-panels" style="margin-top:18px">
    <div class="card">
        <div class="toolbar">
            <div><h2>Ordens em andamento</h2><p class="card-subtitle">Prioridade por previsão de entrega</p></div>
            <a class="btn btn-light btn-sm" href="ordens.php">Ver todas</a>
        </div>
        <?php if (!$ordens): ?>
            <p class="muted">Nenhuma OS em andamento.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>OS</th><th>Cliente</th><th>Status</th><th>Entrega</th><th>Total</th></tr></thead>
                    <tbody>
                    <?php foreach ($ordens as $os): ?>
                        <tr>
                            <td><a href="ordem.php?id=<?= (int)$os['id'] ?>"><strong><?= e($os['numero']) ?></strong></a></td>
                            <td><?= e($os['cliente_nome']) ?><br><span class="small muted"><?= e($os['telefone']) ?></span></td>
                            <td><span class="badge <?= statusClass($os['status']) ?>"><?= e(statusLabel($os['status'])) ?></span></td>
                            <td><?= dateBR($os['previsao_entrega']) ?></td>
                            <td><?= money($os['total']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    <div class="card">
        <h2>Fluxo operacional</h2>
        <p class="card-subtitle">Dinâmica principal do atendimento</p>
        <div class="timeline">
            <div class="timeline-item"><span class="timeline-dot"></span><div><strong>1. Receber peças</strong><br><span class="muted">Cadastrar cliente, descrever peças, manchas e avarias.</span></div></div>
            <div class="timeline-item"><span class="timeline-dot"></span><div><strong>2. Gerar OS</strong><br><span class="muted">Emitir PDF para impressão ou envio pelo WhatsApp.</span></div></div>
            <div class="timeline-item"><span class="timeline-dot"></span><div><strong>3. Produção</strong><br><span class="muted">Atualizar status: lavagem, secagem, passadoria e pronta.</span></div></div>
            <div class="timeline-item"><span class="timeline-dot"></span><div><strong>4. Entrega e caixa</strong><br><span class="muted">Registrar pagamento, baixa e histórico do cliente.</span></div></div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/layout_bottom.php'; ?>
