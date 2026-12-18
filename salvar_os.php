<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
checkCsrf();
$pdo = db();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') redirect('nova_os.php');

try {
    $pdo->beginTransaction();

    $tipoCliente = $_POST['tipo_cliente'] ?? 'existente';
    if ($tipoCliente === 'novo') {
        $nome = trim($_POST['novo_nome'] ?? '');
        if ($nome === '') throw new RuntimeException('Informe o nome do novo cliente.');
        $stmt = $pdo->prepare('INSERT INTO clientes (nome, telefone, endereco) VALUES (?,?,?)');
        $stmt->execute([$nome, trim($_POST['novo_telefone'] ?? ''), trim($_POST['novo_endereco'] ?? '')]);
        $clienteId = (int)$pdo->lastInsertId();
    } else {
        $clienteId = (int)($_POST['cliente_id'] ?? 0);
        if ($clienteId <= 0) throw new RuntimeException('Selecione um cliente.');
    }

    $dataEntrada = $_POST['data_entrada'] ?: date('Y-m-d');
    $previsao = $_POST['previsao_entrega'] ?: date('Y-m-d', strtotime('+3 days'));
    $desconto = brToDecimal($_POST['desconto'] ?? '0');
    $acrescimo = brToDecimal($_POST['acrescimo'] ?? '0');

    $stmt = $pdo->prepare('INSERT INTO ordens_servico (numero, cliente_id, usuario_id, data_entrada, previsao_entrega, tipo_entrega, status, desconto, acrescimo, observacoes) VALUES (?,?,?,?,?,?,?,?,?,?)');
    $stmt->execute(['TEMP', $clienteId, currentUser()['id'], $dataEntrada, $previsao, $_POST['tipo_entrega'] ?? 'retirada', 'recebida', $desconto, $acrescimo, trim($_POST['observacoes'] ?? '')]);
    $ordemId = (int)$pdo->lastInsertId();
    $numero = osNumero($ordemId);
    $pdo->prepare('UPDATE ordens_servico SET numero=? WHERE id=?')->execute([$numero, $ordemId]);

    $pecas = $_POST['peca'] ?? [];
    $servicos = $_POST['servico_id'] ?? [];
    $qtds = $_POST['qtd'] ?? [];
    $valores = $_POST['valor_unitario'] ?? [];
    $cores = $_POST['cor_marca'] ?? [];
    $obs = $_POST['obs_item'] ?? [];
    $insertItem = $pdo->prepare('INSERT INTO ordem_itens (ordem_id, servico_id, peca, cor_marca, quantidade, valor_unitario, total, observacoes) VALUES (?,?,?,?,?,?,?,?)');
    $itemsCount = 0;
    foreach ($pecas as $i => $peca) {
        $peca = trim((string)$peca);
        $servicoId = (int)($servicos[$i] ?? 0);
        $qtd = max(1, (int)($qtds[$i] ?? 1));
        $valor = brToDecimal($valores[$i] ?? '0');
        if ($peca === '' || $servicoId <= 0) continue;
        $total = round($qtd * $valor, 2);
        $insertItem->execute([$ordemId, $servicoId, $peca, trim($cores[$i] ?? ''), $qtd, $valor, $total, trim($obs[$i] ?? '')]);
        $itemsCount++;
    }
    if ($itemsCount === 0) throw new RuntimeException('Adicione pelo menos uma peça/serviço na OS.');

    recalcOrder($ordemId);

    $valorPago = brToDecimal($_POST['valor_pago'] ?? '0');
    $forma = trim($_POST['forma_pagamento'] ?? '');
    if ($valorPago > 0) {
        $stmt = $pdo->prepare('INSERT INTO pagamentos (ordem_id, usuario_id, valor, forma_pagamento, data_pagamento, observacoes) VALUES (?,?,?,?,NOW(),?)');
        $stmt->execute([$ordemId, currentUser()['id'], $valorPago, $forma ?: 'Não informado', 'Entrada no recebimento']);
        recalcOrder($ordemId);
    }

    $pdo->commit();
    flash('success', 'OS ' . $numero . ' criada com sucesso.');
    redirect('ordem.php?id=' . $ordemId);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('danger', 'Erro ao salvar OS: ' . $e->getMessage());
    redirect('nova_os.php');
}
