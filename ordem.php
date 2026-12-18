<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
checkCsrf();
$pdo = db();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if (!$id) redirect('ordens.php');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'status') {
            $novo = $_POST['status'] ?? 'recebida';
            if (!array_key_exists($novo, statusOs())) throw new RuntimeException('Status inválido.');
            $stmt = $pdo->prepare("UPDATE ordens_servico SET status=?, data_entrega = IF(? = 'entregue', COALESCE(data_entrega,NOW()), data_entrega), updated_at=NOW() WHERE id=?");
            $stmt->execute([$novo, $novo, $id]);
            $pdo->prepare('INSERT INTO os_movimentos (ordem_id, usuario_id, status, observacao) VALUES (?,?,?,?)')->execute([$id, currentUser()['id'], $novo, trim($_POST['observacao_status'] ?? '')]);
            flash('success', 'Status atualizado.');
        }
        if ($action === 'pagamento') {
            $valor = brToDecimal($_POST['valor'] ?? '0');
            if ($valor <= 0) throw new RuntimeException('Informe um valor maior que zero.');
            $stmt = $pdo->prepare('INSERT INTO pagamentos (ordem_id, usuario_id, valor, forma_pagamento, data_pagamento, observacoes) VALUES (?,?,?,?,NOW(),?)');
            $stmt->execute([$id, currentUser()['id'], $valor, trim($_POST['forma_pagamento'] ?? 'Pix'), trim($_POST['observacoes_pagamento'] ?? '')]);
            recalcOrder($id);
            flash('success', 'Pagamento registrado.');
        }
    } catch (Throwable $e) {
        flash('danger', $e->getMessage());
    }
    redirect('ordem.php?id=' . $id);
}

$stmt = $pdo->prepare('SELECT o.*, c.nome AS cliente_nome, c.telefone, c.email, c.endereco, c.documento, u.nome AS usuario_nome FROM ordens_servico o JOIN clientes c ON c.id=o.cliente_id LEFT JOIN usuarios u ON u.id=o.usuario_id WHERE o.id=?');
$stmt->execute([$id]);
$os = $stmt->fetch();
if (!$os) { flash('danger','OS não encontrada.'); redirect('ordens.php'); }
$stmt = $pdo->prepare('SELECT oi.*, s.nome AS servico_nome, s.categoria FROM ordem_itens oi JOIN servicos s ON s.id=oi.servico_id WHERE oi.ordem_id=? ORDER BY oi.id ASC');
$stmt->execute([$id]);
$itens = $stmt->fetchAll();
$stmt = $pdo->prepare('SELECT p.*, u.nome AS usuario_nome FROM pagamentos p LEFT JOIN usuarios u ON u.id=p.usuario_id WHERE p.ordem_id=? ORDER BY p.id DESC');
$stmt->execute([$id]);
$pagamentos = $stmt->fetchAll();
$stmt = $pdo->prepare('SELECT m.*, u.nome AS usuario_nome FROM os_movimentos m LEFT JOIN usuarios u ON u.id=m.usuario_id WHERE m.ordem_id=? ORDER BY m.id DESC');
$stmt->execute([$id]);
$movimentos = $stmt->fetchAll();
$title = 'OS ' . $os['numero'];
$subtitle = 'Detalhes, produção, pagamento e impressão';
include __DIR__ . '/includes/layout_top.php';
?>
<section class="grid grid-3">
    <div class="card" style="grid-column:span 2">
        <div class="os-header">
            <div class="os-title"><strong><?= e($os['numero']) ?></strong><span class="muted">Cliente: <?= e($os['cliente_nome']) ?></span></div>
            <div class="actions"><a class="btn btn-info" target="_blank" href="os_pdf.php?id=<?= (int)$os['id'] ?>">Abrir PDF</a><a class="btn btn-light" href="ordens.php">Voltar</a></div>
        </div>
        <div class="grid grid-3">
            <div><span class="small muted">Status</span><br><span class="badge <?= statusClass($os['status']) ?>"><?= e(statusLabel($os['status'])) ?></span></div>
            <div><span class="small muted">Pagamento</span><br><span class="badge <?= paymentClass($os['status_pagamento']) ?>"><?= e(paymentLabel($os['status_pagamento'])) ?></span></div>
            <div><span class="small muted">Previsão</span><br><strong><?= dateBR($os['previsao_entrega']) ?></strong></div>
        </div>
        <h3 style="margin-top:20px">Peças recebidas</h3>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Peça</th><th>Serviço</th><th>Qtd.</th><th>Unitário</th><th>Total</th><th>Observações</th></tr></thead>
                <tbody>
                <?php foreach ($itens as $item): ?>
                    <tr>
                        <td><strong><?= e($item['peca']) ?></strong><br><span class="small muted"><?= e($item['cor_marca']) ?></span></td>
                        <td><?= e($item['servico_nome']) ?><br><span class="small muted"><?= e($item['categoria']) ?></span></td>
                        <td><?= (int)$item['quantidade'] ?></td>
                        <td><?= money($item['valor_unitario']) ?></td>
                        <td><strong><?= money($item['total']) ?></strong></td>
                        <td><?= e($item['observacoes']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if ($os['observacoes']): ?><h3>Observações gerais</h3><p><?= nl2br(e($os['observacoes'])) ?></p><?php endif; ?>
    </div>

    <div class="grid">
        <div class="card">
            <h3>Resumo financeiro</h3>
            <div class="kpi-list">
                <div class="kpi-line"><span>Subtotal</span><strong><?= money($os['subtotal']) ?></strong></div>
                <div class="kpi-line"><span>Desconto</span><strong><?= money($os['desconto']) ?></strong></div>
                <div class="kpi-line"><span>Acréscimo</span><strong><?= money($os['acrescimo']) ?></strong></div>
                <div class="kpi-line"><span>Total</span><strong><?= money($os['total']) ?></strong></div>
                <div class="kpi-line"><span>Pago</span><strong><?= money($os['valor_pago']) ?></strong></div>
                <div class="kpi-line"><span>Saldo</span><strong><?= money(max(0, $os['total'] - $os['valor_pago'])) ?></strong></div>
            </div>
        </div>
        <div class="card">
            <h3>Atualizar status</h3>
            <form method="post" class="form">
                <?= csrfInput() ?><input type="hidden" name="id" value="<?= (int)$os['id'] ?>"><input type="hidden" name="action" value="status">
                <div class="field"><label>Status</label><select name="status"><?php foreach (statusOs() as $k=>$v): ?><option value="<?= e($k) ?>" <?= $os['status']===$k?'selected':'' ?>><?= e($v) ?></option><?php endforeach; ?></select></div>
                <div class="field"><label>Observação</label><textarea name="observacao_status" placeholder="Ex.: peça finalizada, aguardando retirada..."></textarea></div>
                <button class="btn btn-primary" type="submit">Atualizar</button>
            </form>
        </div>
        <div class="card">
            <h3>Registrar pagamento</h3>
            <form method="post" class="form">
                <?= csrfInput() ?><input type="hidden" name="id" value="<?= (int)$os['id'] ?>"><input type="hidden" name="action" value="pagamento">
                <div class="field"><label>Valor</label><input class="input" data-money name="valor" value="<?= number_format(max(0, $os['total']-$os['valor_pago']),2,',','.') ?>"></div>
                <div class="field"><label>Forma</label><select name="forma_pagamento"><option>Pix</option><option>Dinheiro</option><option>Cartão de débito</option><option>Cartão de crédito</option><option>Prazo</option></select></div>
                <div class="field"><label>Observação</label><input class="input" name="observacoes_pagamento"></div>
                <button class="btn btn-success" type="submit">Registrar</button>
            </form>
        </div>
    </div>
</section>

<section class="grid grid-2" style="margin-top:18px">
    <div class="card">
        <h3>Pagamentos</h3>
        <?php if (!$pagamentos): ?><p class="muted">Nenhum pagamento registrado.</p><?php else: ?>
            <div class="table-wrap"><table class="table"><thead><tr><th>Data</th><th>Valor</th><th>Forma</th><th>Usuário</th></tr></thead><tbody><?php foreach ($pagamentos as $p): ?><tr><td><?= dateTimeBR($p['data_pagamento']) ?></td><td><?= money($p['valor']) ?></td><td><?= e($p['forma_pagamento']) ?></td><td><?= e($p['usuario_nome']) ?></td></tr><?php endforeach; ?></tbody></table></div>
        <?php endif; ?>
    </div>
    <div class="card">
        <h3>Movimentações</h3>
        <?php if (!$movimentos): ?><p class="muted">Nenhuma movimentação registrada.</p><?php else: ?>
            <div class="timeline"><?php foreach ($movimentos as $m): ?><div class="timeline-item"><span class="timeline-dot"></span><div><strong><?= e(statusLabel($m['status'])) ?></strong><br><span class="small muted"><?= dateTimeBR($m['created_at']) ?> por <?= e($m['usuario_nome']) ?></span><br><?= e($m['observacao']) ?></div></div><?php endforeach; ?></div>
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/includes/layout_bottom.php'; ?>
