<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
$pdo = db();
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT o.*, c.nome AS cliente_nome, c.telefone, c.email, c.endereco, c.documento, u.nome AS usuario_nome FROM ordens_servico o JOIN clientes c ON c.id=o.cliente_id LEFT JOIN usuarios u ON u.id=o.usuario_id WHERE o.id=?');
$stmt->execute([$id]);
$os = $stmt->fetch();
if (!$os) exit('OS não encontrada.');
$stmt = $pdo->prepare('SELECT oi.*, s.nome AS servico_nome FROM ordem_itens oi JOIN servicos s ON s.id=oi.servico_id WHERE oi.ordem_id=? ORDER BY oi.id ASC');
$stmt->execute([$id]);
$itens = $stmt->fetchAll();
$empresa = [
    'nome' => getConfig('empresa_nome','DRY CLEANING'),
    'telefone' => getConfig('empresa_telefone',''),
    'endereco' => getConfig('empresa_endereco',''),
    'cnpj' => getConfig('empresa_cnpj',''),
    'termos' => getConfig('termos_os','As peças foram recebidas conforme descrito nesta ordem. Manchas, avarias e características informadas ficam registradas para conferência no ato da entrega.'),
];
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($os['numero']) ?> | <?= e($empresa['nome']) ?></title>
<link rel="stylesheet" href="assets/css/style.css?v=1.0.0">
<style>
body{background:#fff}.pdf-page{max-width:900px;margin:0 auto;padding:20px}.pdf-actions{display:flex;gap:8px;justify-content:flex-end;margin-bottom:14px}.pdf-logo{width:64px;height:64px;border-radius:22px;background:linear-gradient(135deg,#0f766e,#14b8a6);color:#fff;display:grid;place-items:center;font-weight:800;font-size:1.2rem}.pdf-head{display:flex;justify-content:space-between;align-items:flex-start;gap:18px;border-bottom:2px solid #0f766e;padding-bottom:14px;margin-bottom:16px}.pdf-brand{display:flex;align-items:center;gap:12px}.pdf-brand h1{margin:0}.pdf-box{border:1px solid #dfe8e5;border-radius:16px;padding:14px;margin-bottom:14px}.pdf-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}.pdf-total{font-size:1.28rem}.watermark{position:fixed;inset:45% auto auto 18%;font-size:5rem;color:rgba(15,118,110,.04);transform:rotate(-20deg);font-weight:900;z-index:-1}@media print{.pdf-actions{display:none}.pdf-page{padding:0;max-width:none}.watermark{display:block}}
</style>
</head>
<body>
<div class="pdf-page">
    <div class="pdf-actions no-print"><button class="btn btn-primary" onclick="window.print()">Imprimir / Salvar em PDF</button><a class="btn btn-light" href="ordem.php?id=<?= (int)$os['id'] ?>">Voltar</a></div>
    <div class="watermark">DRY CLEANING</div>
    <header class="pdf-head">
        <div class="pdf-brand"><div class="pdf-logo">DC</div><div><h1><?= e($empresa['nome']) ?></h1><p class="muted"><?= e($empresa['endereco']) ?><br><?= e($empresa['telefone']) ?> <?= $empresa['cnpj'] ? ' • CNPJ: ' . e($empresa['cnpj']) : '' ?></p></div></div>
        <div class="right"><h2>Ordem de Serviço</h2><strong><?= e($os['numero']) ?></strong><br><span class="badge <?= statusClass($os['status']) ?>"><?= e(statusLabel($os['status'])) ?></span></div>
    </header>

    <section class="pdf-grid">
        <div class="pdf-box"><h3>Cliente</h3><p><strong><?= e($os['cliente_nome']) ?></strong><br><?= e($os['telefone']) ?><br><?= e($os['email']) ?><br><?= e($os['documento']) ?><br><?= nl2br(e($os['endereco'])) ?></p></div>
        <div class="pdf-box"><h3>Atendimento</h3><p>Entrada: <strong><?= dateBR($os['data_entrada']) ?></strong><br>Previsão: <strong><?= dateBR($os['previsao_entrega']) ?></strong><br>Tipo: <strong><?= $os['tipo_entrega']==='entrega'?'Entrega em domicílio':'Retirada na loja' ?></strong><br>Atendente: <?= e($os['usuario_nome']) ?></p></div>
    </section>

    <section class="pdf-box">
        <h3>Peças e serviços</h3>
        <table class="table" style="min-width:0">
            <thead><tr><th>Peça</th><th>Serviço</th><th>Qtd.</th><th>Unitário</th><th>Total</th><th>Observações</th></tr></thead>
            <tbody>
            <?php foreach ($itens as $item): ?>
                <tr><td><strong><?= e($item['peca']) ?></strong><br><span class="small muted"><?= e($item['cor_marca']) ?></span></td><td><?= e($item['servico_nome']) ?></td><td><?= (int)$item['quantidade'] ?></td><td><?= money($item['valor_unitario']) ?></td><td><strong><?= money($item['total']) ?></strong></td><td><?= e($item['observacoes']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section class="pdf-grid">
        <div class="pdf-box"><h3>Observações</h3><p><?= nl2br(e($os['observacoes'] ?: 'Sem observações gerais.')) ?></p><h3>Termos</h3><p class="terms"><?= nl2br(e($empresa['termos'])) ?></p></div>
        <div class="pdf-box"><h3>Resumo financeiro</h3><div class="kpi-list"><div class="kpi-line"><span>Subtotal</span><strong><?= money($os['subtotal']) ?></strong></div><div class="kpi-line"><span>Desconto</span><strong><?= money($os['desconto']) ?></strong></div><div class="kpi-line"><span>Acréscimo</span><strong><?= money($os['acrescimo']) ?></strong></div><div class="kpi-line pdf-total"><span>Total</span><strong><?= money($os['total']) ?></strong></div><div class="kpi-line"><span>Pago</span><strong><?= money($os['valor_pago']) ?></strong></div><div class="kpi-line"><span>Saldo</span><strong><?= money(max(0,$os['total']-$os['valor_pago'])) ?></strong></div></div></div>
    </section>

    <section class="signature-grid">
        <div class="signature">Assinatura do cliente</div>
        <div class="signature">Responsável pela loja</div>
    </section>
</div>
</body>
</html>
