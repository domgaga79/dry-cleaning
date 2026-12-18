<?php
require_once __DIR__ . '/../config/database.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('DRY_CLEANING_SESS');
    session_start();
}

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function appUrl(string $path = ''): string
{
    $base = APP_URL;
    if (!$base) {
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        $scheme = $https ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
        $script = $script === '/' ? '' : rtrim($script, '/');
        $base = $scheme . '://' . $host . $script;
    }
    return rtrim($base, '/') . '/' . ltrim($path, '/');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function getFlashes(): array
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfInput(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrfToken()) . '">';
}

function checkCsrf(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        $sent = $_POST['csrf'] ?? '';
        if (!$sent || !hash_equals($_SESSION['csrf'] ?? '', $sent)) {
            http_response_code(419);
            exit('Token de segurança inválido. Atualize a página e tente novamente.');
        }
    }
}

function brToDecimal($value): float
{
    $value = trim((string)$value);
    if ($value === '') return 0.0;
    $value = str_replace(['R$', ' ', '.'], '', $value);
    $value = str_replace(',', '.', $value);
    return round((float)$value, 2);
}

function money($value): string
{
    return 'R$ ' . number_format((float)$value, 2, ',', '.');
}

function dateBR(?string $date): string
{
    if (!$date) return '-';
    $ts = strtotime($date);
    return $ts ? date('d/m/Y', $ts) : '-';
}

function dateTimeBR(?string $date): string
{
    if (!$date) return '-';
    $ts = strtotime($date);
    return $ts ? date('d/m/Y H:i', $ts) : '-';
}

function onlyDigits(?string $value): string
{
    return preg_replace('/\D+/', '', (string)$value);
}

function whatsappLink(?string $phone, string $message = ''): string
{
    $digits = onlyDigits($phone);
    if (!$digits) return '#';
    if (strlen($digits) <= 11) {
        $digits = '55' . $digits;
    }
    return 'https://wa.me/' . $digits . ($message ? '?text=' . urlencode($message) : '');
}

function getConfig(string $key, string $default = ''): string
{
    try {
        $stmt = db()->prepare('SELECT valor FROM configuracoes WHERE chave = ? LIMIT 1');
        $stmt->execute([$key]);
        $row = $stmt->fetch();
        return $row ? (string)$row['valor'] : $default;
    } catch (Throwable $e) {
        return $default;
    }
}

function setConfig(string $key, string $value): void
{
    $stmt = db()->prepare('INSERT INTO configuracoes (chave, valor) VALUES (?, ?) ON DUPLICATE KEY UPDATE valor = VALUES(valor)');
    $stmt->execute([$key, $value]);
}

function statusOs(): array
{
    return [
        'recebida' => 'Recebida',
        'analise' => 'Em análise',
        'lavagem' => 'Em lavagem',
        'secagem' => 'Secagem',
        'passadoria' => 'Passadoria',
        'pronta' => 'Pronta para retirada',
        'entregue' => 'Entregue',
        'cancelada' => 'Cancelada',
    ];
}

function statusLabel(string $status): string
{
    $all = statusOs();
    return $all[$status] ?? ucfirst($status);
}

function statusClass(string $status): string
{
    return match ($status) {
        'recebida' => 'badge-soft-primary',
        'analise' => 'badge-soft-warning',
        'lavagem', 'secagem', 'passadoria' => 'badge-soft-info',
        'pronta' => 'badge-soft-success',
        'entregue' => 'badge-soft-dark',
        'cancelada' => 'badge-soft-danger',
        default => 'badge-soft-secondary',
    };
}

function paymentLabel(string $status): string
{
    return match ($status) {
        'pago' => 'Pago',
        'parcial' => 'Parcial',
        default => 'Em aberto',
    };
}

function paymentClass(string $status): string
{
    return match ($status) {
        'pago' => 'badge-soft-success',
        'parcial' => 'badge-soft-warning',
        default => 'badge-soft-danger',
    };
}

function currentPage(): string
{
    return basename($_SERVER['SCRIPT_NAME'] ?? '');
}

function osNumero(int $id): string
{
    return 'OS-' . date('Ym') . '-' . str_pad((string)$id, 5, '0', STR_PAD_LEFT);
}

function recalcOrder(int $ordemId): void
{
    $pdo = db();
    $stmt = $pdo->prepare('SELECT COALESCE(SUM(total),0) AS subtotal FROM ordem_itens WHERE ordem_id = ?');
    $stmt->execute([$ordemId]);
    $subtotal = (float)($stmt->fetch()['subtotal'] ?? 0);

    $stmt = $pdo->prepare('SELECT desconto, acrescimo FROM ordens_servico WHERE id = ?');
    $stmt->execute([$ordemId]);
    $os = $stmt->fetch();
    if (!$os) return;

    $total = max(0, $subtotal - (float)$os['desconto'] + (float)$os['acrescimo']);

    $stmt = $pdo->prepare('SELECT COALESCE(SUM(valor),0) AS pago FROM pagamentos WHERE ordem_id = ?');
    $stmt->execute([$ordemId]);
    $pago = (float)($stmt->fetch()['pago'] ?? 0);

    $statusPagamento = 'aberto';
    if ($pago > 0 && $pago < $total) $statusPagamento = 'parcial';
    if ($total > 0 && $pago >= $total) $statusPagamento = 'pago';

    $stmt = $pdo->prepare('UPDATE ordens_servico SET subtotal = ?, total = ?, valor_pago = ?, status_pagamento = ?, updated_at = NOW() WHERE id = ?');
    $stmt->execute([$subtotal, $total, $pago, $statusPagamento, $ordemId]);
}
