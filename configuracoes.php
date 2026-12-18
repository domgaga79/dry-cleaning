<?php
require_once __DIR__ . '/includes/auth.php';
requireRole(['admin']);
checkCsrf();
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    foreach (['empresa_nome','empresa_telefone','empresa_endereco','empresa_cnpj','termos_os'] as $key) {
        setConfig($key, trim($_POST[$key] ?? ''));
    }
    flash('success','Configurações salvas.');
    redirect('configuracoes.php');
}
$title = 'Configurações';
$subtitle = 'Dados exibidos na OS em PDF';
include __DIR__ . '/includes/layout_top.php';
?>
<section class="card" style="max-width:900px">
    <h2>Dados da empresa</h2>
    <form method="post" class="form">
        <?= csrfInput() ?>
        <div class="form-row"><div class="field"><label>Nome da empresa</label><input class="input" name="empresa_nome" value="<?= e(getConfig('empresa_nome','DRY CLEANING')) ?>"></div><div class="field"><label>Telefone</label><input class="input" name="empresa_telefone" value="<?= e(getConfig('empresa_telefone','')) ?>"></div></div>
        <div class="form-row"><div class="field"><label>CNPJ</label><input class="input" name="empresa_cnpj" value="<?= e(getConfig('empresa_cnpj','')) ?>"></div><div class="field"><label>Endereço</label><input class="input" name="empresa_endereco" value="<?= e(getConfig('empresa_endereco','')) ?>"></div></div>
        <div class="field"><label>Termos da OS</label><textarea name="termos_os"><?= e(getConfig('termos_os','As peças foram recebidas conforme descrito nesta ordem. Manchas, avarias e características informadas ficam registradas para conferência no ato da entrega.')) ?></textarea></div>
        <button class="btn btn-primary">Salvar configurações</button>
    </form>
</section>
<?php include __DIR__ . '/includes/layout_bottom.php'; ?>
