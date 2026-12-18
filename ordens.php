<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
$pdo = db();
$status = trim($_GET['status'] ?? '');
$q = trim($_GET['q'] ?? '');
$clienteId = (int)($_GET['cliente_id'] ?? 0);
$where = 'WHERE 1=1';
$params = [];
if ($status !== '') { $where .= ' AND o.status=?'; $params[] = $status; }
if ($clienteId > 0) { $where .= ' AND o.cliente_id=?'; $params[] = $clienteId; }
if ($q !== '') { $where .= ' AND (o.numero LIKE ? OR c.nome LIKE ? OR c.telefone LIKE ?)'; $like = '%' . $q . '%'; array_push($params, $like, $like, $like); }
$stmt = $pdo->prepare("SELECT o.*, c.nome AS cliente_nome, c.telefone, COUNT(oi.id) AS itens FROM ordens_servico o JOIN clientes c ON c.id=o.cliente_id LEFT JOIN ordem_itens oi ON oi.ordem_id=o.id $where GROUP BY o.id ORDER BY o.id DESC LIMIT 300");
$stmt->execute($params);
$ordens = $stmt->fetchAll();
$title = 'Ordens de Serviço';
$subtitle = 'Consulta e acompanhamento das OS';
include __DIR__ . '/includes/layout_top.php';
?>
<section class="card">
    <div class="toolbar">
        <div><h2>Lista de ordens</h2><p class="card-subtitle">Filtre por status, cliente, telefone ou número da OS.</p></div>
        <a class="btn btn-primary" href="nova_os.php">+ Nova OS</a>
    </div>
    <form class="search-form" method="get" style="margin-bottom:14px">
        <input class="input" name="q" placeholder="Buscar OS, cliente ou telefone" value="<?= e($q) ?>">
        <select name="status">
            <option value="">Todos os status</option>
            <?php foreach (statusOs() as $k => $v): ?><option value="<?= e($k) ?>" <?= $status===$k?'selected':'' ?>><?= e($v) ?></option><?php endforeach; ?>
        </select>
        <?php if ($clienteId): ?><input type="hidden" name="cliente_id" value="<?= $clienteId ?>"><?php endif; ?>
        <button class="btn btn-light" type="submit">Filtrar</button>
        <a class="btn btn-light" href="ordens.php">Limpar</a>
    </form>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>OS</th><th>Cliente</th><th>Entrada/Previsão</th><th>Status</th><th>Pagamento</th><th>Itens</th><th>Total</th><th>Ações</th></tr></thead>
            <tbody>
            <?php foreach ($ordens as $os): ?>
                <tr>
                    <td><strong><?= e($os['numero']) ?></strong><br><span class="small muted">Criada em <?= dateTimeBR($os['created_at']) ?></span></td>
                    <td><?= e($os['cliente_nome']) ?><br><span class="small muted"><?= e($os['telefone']) ?></span></td>
                    <td><?= dateBR($os['data_entrada']) ?><br><span class="small muted">Entrega: <?= dateBR($os['previsao_entrega']) ?></span></td>
                    <td><span class="badge <?= statusClass($os['status']) ?>"><?= e(statusLabel($os['status'])) ?></span></td>
                    <td><span class="badge <?= paymentClass($os['status_pagamento']) ?>"><?= e(paymentLabel($os['status_pagamento'])) ?></span><br><span class="small muted">Pago: <?= money($os['valor_pago']) ?></span></td>
                    <td><?= (int)$os['itens'] ?></td>
                    <td><strong><?= money($os['total']) ?></strong></td>
                    <td><div class="actions"><a class="btn btn-light btn-sm" href="ordem.php?id=<?= (int)$os['id'] ?>">Abrir</a><a class="btn btn-info btn-sm" target="_blank" href="os_pdf.php?id=<?= (int)$os['id'] ?>">PDF</a></div></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$ordens): ?><tr><td colspan="8">Nenhuma OS encontrada.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include __DIR__ . '/includes/layout_bottom.php'; ?>
