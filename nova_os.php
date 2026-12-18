<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
$pdo = db();
$clientes = $pdo->query('SELECT id, nome, telefone FROM clientes WHERE ativo=1 ORDER BY nome ASC')->fetchAll();
$servicos = $pdo->query('SELECT * FROM servicos WHERE ativo=1 ORDER BY categoria ASC, nome ASC')->fetchAll();
$title = 'Nova Ordem de Serviço';
$subtitle = 'Recebimento de peças, serviços e previsão de entrega';
include __DIR__ . '/includes/layout_top.php';
?>
<form method="post" action="salvar_os.php" class="form">
    <?= csrfInput() ?>
    <section class="grid grid-3">
        <div class="card">
            <h2>Cliente</h2>
            <div class="field">
                <label>Tipo de atendimento</label>
                <select name="tipo_cliente">
                    <option value="existente">Cliente cadastrado</option>
                    <option value="novo">Novo cliente rápido</option>
                </select>
            </div>
            <div id="bloco-cliente-existente" class="field">
                <label>Selecionar cliente</label>
                <select name="cliente_id">
                    <option value="">Selecione...</option>
                    <?php foreach ($clientes as $c): ?>
                        <option value="<?= (int)$c['id'] ?>"><?= e($c['nome']) ?><?= $c['telefone'] ? ' - ' . e($c['telefone']) : '' ?></option>
                    <?php endforeach; ?>
                </select>
                <p class="help">Cadastre em Clientes caso queira histórico mais completo.</p>
            </div>
            <div id="bloco-novo-cliente" class="form" style="display:none">
                <div class="field"><label>Nome *</label><input class="input" name="novo_nome"></div>
                <div class="field"><label>Telefone/WhatsApp</label><input class="input" name="novo_telefone"></div>
                <div class="field"><label>Endereço</label><textarea name="novo_endereco"></textarea></div>
            </div>
        </div>

        <div class="card">
            <h2>Dados da OS</h2>
            <div class="form-row">
                <div class="field"><label>Entrada</label><input class="input" type="date" name="data_entrada" value="<?= date('Y-m-d') ?>"></div>
                <div class="field"><label>Previsão</label><input class="input" type="date" name="previsao_entrega" value="<?= date('Y-m-d', strtotime('+3 days')) ?>"></div>
            </div>
            <div class="field"><label>Retirada/Entrega</label><select name="tipo_entrega"><option value="retirada">Cliente retira na loja</option><option value="entrega">Entrega em domicílio</option></select></div>
            <div class="field"><label>Observações gerais</label><textarea name="observacoes" placeholder="Ex.: cliente solicitou urgência, cuidados especiais..."></textarea></div>
        </div>

        <div class="card">
            <h2>Valores</h2>
            <div class="form-row">
                <div class="field"><label>Desconto</label><input class="input" data-money name="desconto" value="0,00"></div>
                <div class="field"><label>Acréscimo</label><input class="input" data-money name="acrescimo" value="0,00"></div>
            </div>
            <div class="form-row">
                <div class="field"><label>Entrada paga</label><input class="input" data-money name="valor_pago" value="0,00"></div>
                <div class="field"><label>Forma</label><select name="forma_pagamento"><option value="">Não pago</option><option>Dinheiro</option><option>Pix</option><option>Cartão de débito</option><option>Cartão de crédito</option><option>Prazo</option></select></div>
            </div>
            <div class="totals-box">
                <div class="total-line"><span>Subtotal</span><strong data-subtotal>R$ 0,00</strong></div>
                <div class="total-line"><span>Total</span><strong data-total>R$ 0,00</strong></div>
            </div>
        </div>
    </section>

    <section class="card" style="margin-top:18px">
        <div class="toolbar">
            <div><h2>Peças e serviços</h2><p class="card-subtitle">Descreva cada peça recebida e registre manchas, avarias ou cuidados especiais.</p></div>
            <button class="btn btn-light" type="button" id="add-item">+ Adicionar peça</button>
        </div>
        <div id="itens-os">
            <div class="item-row">
                <div class="field"><label>Peça</label><input class="input" name="peca[]" required placeholder="Ex.: Terno, vestido, edredom"></div>
                <div class="field"><label>Serviço</label><select name="servico_id[]" required><option value="">Selecione...</option><?php foreach ($servicos as $s): ?><option value="<?= (int)$s['id'] ?>" data-preco="<?= e((string)$s['preco_base']) ?>"><?= e($s['nome']) ?> — <?= money($s['preco_base']) ?></option><?php endforeach; ?></select></div>
                <div class="field"><label>Qtd.</label><input class="input" type="number" min="1" name="qtd[]" value="1"></div>
                <div class="field"><label>Unitário</label><input class="input" data-money name="valor_unitario[]" value="0,00"></div>
                <div class="field"><label>Total</label><input class="input" data-row-total readonly value="0,00"></div>
                <button class="btn btn-danger remove-item" type="button">×</button>
                <div class="field"><label>Cor/Marca</label><input class="input" name="cor_marca[]" placeholder="Preto / Marca X"></div>
                <div class="field" style="grid-column:span 5"><label>Observações da peça</label><input class="input" name="obs_item[]" placeholder="Mancha na gola, botão solto, peça delicada..."></div>
            </div>
        </div>
        <div class="actions" style="margin-top:16px">
            <button class="btn btn-primary" type="submit">Salvar e gerar OS</button>
            <a class="btn btn-light" href="ordens.php">Cancelar</a>
        </div>
    </section>
</form>

<template id="item-template">
    <div class="item-row">
        <div class="field"><label>Peça</label><input class="input" name="peca[]" required placeholder="Ex.: Camisa social"></div>
        <div class="field"><label>Serviço</label><select name="servico_id[]" required><option value="">Selecione...</option><?php foreach ($servicos as $s): ?><option value="<?= (int)$s['id'] ?>" data-preco="<?= e((string)$s['preco_base']) ?>"><?= e($s['nome']) ?> — <?= money($s['preco_base']) ?></option><?php endforeach; ?></select></div>
        <div class="field"><label>Qtd.</label><input class="input" type="number" min="1" name="qtd[]" value="1"></div>
        <div class="field"><label>Unitário</label><input class="input" data-money name="valor_unitario[]" value="0,00"></div>
        <div class="field"><label>Total</label><input class="input" data-row-total readonly value="0,00"></div>
        <button class="btn btn-danger remove-item" type="button">×</button>
        <div class="field"><label>Cor/Marca</label><input class="input" name="cor_marca[]"></div>
        <div class="field" style="grid-column:span 5"><label>Observações da peça</label><input class="input" name="obs_item[]"></div>
    </div>
</template>
<?php include __DIR__ . '/includes/layout_bottom.php'; ?>
