<?php
/**
 * Landing Page - DRY CLEANING
 * Página institucional/comercial para higienização de estofados, sofás, colchões e impermeabilização.
 * Ajuste os dados abaixo antes de publicar.
 */
$empresaNome = 'DRY CLEANING';
$empresaSlogan = 'Higienização de estofados';
$whatsappNumero = '5571984674379'; // Substitua pelo WhatsApp da empresa, somente números. Ex: 5571993143374
$instagramUrl = '#';
$enderecoEmpresa = 'Atendimento local e em domicílio';
$emailEmpresa = 'alanataztaz@gmail.com';

function brl($valor) {
    return 'R$ ' . number_format((float)$valor, 2, ',', '.');
}

$mensagemWhatsapp = rawurlencode('Olá, DRY CLEANING! Gostaria de solicitar um orçamento de higienização de estofados.');
$whatsappLink = "https://wa.me/{$whatsappNumero}?text={$mensagemWhatsapp}";

$servicosEstofados = [
    ['icon' => '🛋️', 'titulo' => 'Sofás e estofados', 'texto' => 'Limpeza técnica para sofás fixos, retráteis, reclináveis, de canto, chaise, poltronas, puffs e peças estofadas.'],
    ['icon' => '🛏️', 'titulo' => 'Colchões', 'texto' => 'Higienização para colchão solteiro, casal, queen e king, ajudando na remoção de sujeiras, odores e ácaros.'],
    ['icon' => '🪑', 'titulo' => 'Cadeiras estofadas', 'texto' => 'Atendimento para cadeiras de jantar, escritório, recepção, auditório e ambientes comerciais.'],
    ['icon' => '💧', 'titulo' => 'Impermeabilização', 'texto' => 'Proteção adicional para reduzir absorção de líquidos e facilitar a conservação do tecido.'],
];

$beneficios = [
    ['icon' => '🧼', 'titulo' => 'Higienização profunda', 'texto' => 'Processo indicado para sujeiras acumuladas, poeira, odores e resíduos do uso diário.'],
    ['icon' => '🏠', 'titulo' => 'Atendimento em domicílio', 'texto' => 'A equipe vai até o local para avaliar e executar o serviço com agendamento prévio.'],
    ['icon' => '🌬️', 'titulo' => 'Baixa umidade quando aplicável', 'texto' => 'Técnica adequada ao tipo de tecido para favorecer conservação e secagem correta.'],
    ['icon' => '✅', 'titulo' => 'Avaliação antes do serviço', 'texto' => 'Análise do tecido, tamanho, manchas, odores e nível de sujeira antes da execução.'],
];

$precosEstofados = [
    ['servico' => 'Sofá 2 lugares simples', 'descricao' => 'Higienização por extração ou técnica indicada', 'valor' => 'A partir de ' . brl(180.00)],
    ['servico' => 'Sofá 3 lugares simples', 'descricao' => 'Higienização completa do assento e encosto', 'valor' => 'A partir de ' . brl(240.00)],
    ['servico' => 'Sofá retrátil 2 lugares', 'descricao' => 'Inclui detalhamento de frestas e áreas de maior contato', 'valor' => 'A partir de ' . brl(260.00)],
    ['servico' => 'Sofá retrátil 3 lugares', 'descricao' => 'Modelo maior com mais área de tecido', 'valor' => 'A partir de ' . brl(340.00)],
    ['servico' => 'Sofá de canto ou chaise', 'descricao' => 'Valor conforme módulos, tamanho e tecido', 'valor' => 'A partir de ' . brl(450.00)],
    ['servico' => 'Poltrona', 'descricao' => 'Higienização individual', 'valor' => 'A partir de ' . brl(120.00)],
    ['servico' => 'Cadeira estofada', 'descricao' => 'Valor unitário; desconto para conjuntos', 'valor' => 'A partir de ' . brl(35.00)],
    ['servico' => 'Puff', 'descricao' => 'Limpeza por peça', 'valor' => 'A partir de ' . brl(70.00)],
    ['servico' => 'Colchão solteiro', 'descricao' => 'Higienização de um lado; dois lados sob avaliação', 'valor' => 'A partir de ' . brl(140.00)],
    ['servico' => 'Colchão casal', 'descricao' => 'Higienização de um lado; dois lados sob avaliação', 'valor' => 'A partir de ' . brl(180.00)],
    ['servico' => 'Colchão queen/king', 'descricao' => 'Higienização de colchões maiores', 'valor' => 'A partir de ' . brl(220.00)],
    ['servico' => 'Impermeabilização', 'descricao' => 'Proteção adicional para tecidos compatíveis', 'valor' => 'A partir de ' . brl(120.00)],
];

$pacotes = [
    ['nome' => 'Pacote Residencial', 'preco' => 'Sob avaliação', 'texto' => 'Ideal para casas e apartamentos que precisam higienizar mais de um item.', 'itens' => ['Sofás, poltronas e colchões', 'Agendamento em domicílio', 'Condição especial por volume', 'Orientação de secagem e conservação']],
    ['nome' => 'Pacote Comercial', 'preco' => 'Sob orçamento', 'texto' => 'Para clínicas, salões, pousadas, escritórios, recepções e áreas de espera.', 'itens' => ['Cadeiras e poltronas estofadas', 'Agenda recorrente', 'Atendimento por ambiente', 'Recibo conforme operação']],
    ['nome' => 'Pacote Proteção', 'preco' => 'Sob orçamento', 'texto' => 'Combina higienização e impermeabilização para tecidos compatíveis.', 'itens' => ['Avaliação prévia do tecido', 'Proteção contra líquidos', 'Mais facilidade na conservação', 'Indicado para itens de uso frequente']],
];
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($empresaNome) ?> | Higienização de Estofados</title>
    <meta name="description" content="DRY CLEANING: higienização de sofás, colchões, poltronas, cadeiras estofadas, puffs e impermeabilização.">
    <meta name="theme-color" content="#0f766e">
    <meta property="og:title" content="<?= htmlspecialchars($empresaNome) ?> | Higienização de Estofados">
    <meta property="og:description" content="Sofás, colchões, poltronas, cadeiras e estofados com cuidado profissional.">
    <meta property="og:type" content="website">
    <link rel="icon" href="marca_dry_clean.png" type="image/png">
    <style>
        :root {
            --bg: #f7fbfb;
            --surface: #ffffff;
            --surface-2: #eefafa;
            --text: #10201f;
            --muted: #637371;
            --brand: #0f766e;
            --brand-dark: #115e59;
            --brand-soft: #ccfbf1;
            --blue: #0ea5e9;
            --line: rgba(15, 118, 110, .14);
            --shadow: 0 20px 50px rgba(15, 118, 110, .13);
            --radius: 28px;
            --max: 1180px;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; overflow-x: hidden; }
        body {
            margin: 0;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(14,165,233,.16), transparent 32rem),
                radial-gradient(circle at 88% 12%, rgba(15,118,110,.22), transparent 26rem),
                var(--bg);
            overflow-x: hidden;
        }
        a { color: inherit; text-decoration: none; }
        img, svg { max-width: 100%; }

        .container { width: min(var(--max), calc(100% - 32px)); margin: 0 auto; }
        .topbar {
            position: sticky;
            top: 0;
            z-index: 40;
            backdrop-filter: blur(18px);
            background: rgba(247,251,251,.82);
            border-bottom: 1px solid var(--line);
        }
        .nav {
            min-height: 78px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            min-width: 0;
        }
        .brand-mark {
            width: 130px;
            height: 130px;
            border-radius: 100%;
            display: grid;
            place-items: center;
            background: transparent;
            color: white;
            font-size: 25px;
            box-shadow: transparent;
            position: relative;
            overflow: hidden;
        }
        .brand-mark::after {
            content: "";
            position: absolute;
            inset: -45% auto -45% -70%;
            width: 42%;
            transform: rotate(18deg);
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.86), transparent);
            animation: shine 3.8s ease-in-out infinite;
        }
        @keyframes shine { 0%, 45% { left: -70%; } 75%, 100% { left: 130%; } }
        .brand-title { display: grid; line-height: 1.05; min-width: 0; }
        .brand-title strong { font-size: 1.05rem; letter-spacing: -.02em; white-space: nowrap; }
        .brand-title span { color: var(--muted); font-size: .82rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #35504d;
            font-size: .94rem;
        }
        .nav-links a { padding: 10px 12px; border-radius: 999px; transition: .2s ease; }
        .nav-links a:hover { background: var(--surface-2); color: var(--brand-dark); }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 46px;
            padding: 12px 18px;
            border-radius: 999px;
            border: 1px solid transparent;
            font-weight: 700;
            transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
            cursor: pointer;
            white-space: nowrap;
        }
        .btn:hover { transform: translateY(-2px); }
        .btn-primary {
            color: white;
            background: linear-gradient(135deg, var(--brand), var(--blue));
            box-shadow: 0 16px 30px rgba(15,118,110,.22);
        }
        .btn-secondary {
            color: var(--brand-dark);
            border-color: var(--line);
            background: rgba(255,255,255,.78);
        }

        .hero { padding: 78px 0 54px; }
        .hero-grid {
            display: grid;
            grid-template-columns: 1.08fr .92fr;
            gap: 38px;
            align-items: center;
        }
        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 8px 12px;
            border-radius: 999px;
            color: var(--brand-dark);
            background: rgba(204,251,241,.72);
            border: 1px solid rgba(15,118,110,.16);
            font-weight: 700;
            font-size: .9rem;
        }
        h1 {
            margin: 20px 0 18px;
            font-size: clamp(2.35rem, 6vw, 5.15rem);
            line-height: .96;
            letter-spacing: -.07em;
        }
        .gradient-text {
            background: linear-gradient(135deg, var(--brand-dark), var(--blue));
            -webkit-background-clip: text;
            color: transparent;
        }
        .hero p.lead {
            color: #445b58;
            font-size: clamp(1.04rem, 1.5vw, 1.25rem);
            line-height: 1.72;
            max-width: 680px;
            margin: 0 0 28px;
        }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; }
        .trust-row {
            display: grid;
            grid-template-columns: repeat(3, minmax(0,1fr));
            gap: 12px;
            margin-top: 28px;
            max-width: 690px;
        }
        .trust-item {
            padding: 16px;
            border-radius: 22px;
            background: rgba(255,255,255,.72);
            border: 1px solid var(--line);
            box-shadow: 0 10px 24px rgba(15,118,110,.06);
        }
        .trust-item strong { display: block; font-size: 1.28rem; letter-spacing: -.04em; }
        .trust-item span { color: var(--muted); font-size: .88rem; }

        .hero-card {
            position: relative;
            min-height: 560px;
            border-radius: 38px;
            padding: 22px;
            background: linear-gradient(145deg, rgba(255,255,255,.88), rgba(236,253,245,.7));
            border: 1px solid rgba(15,118,110,.15);
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        .hero-card::before {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            right: -95px;
            top: -85px;
            border-radius: 50%;
            background: rgba(14,165,233,.18);
        }
        .clean-visual {
            position: relative;
            height: 100%;
            min-height: 510px;
            display: grid;
            align-content: space-between;
            gap: 16px;
        }
        .visual-main {
            border-radius: 32px;
            padding: 26px;
            color: white;
            background:
                linear-gradient(145deg, rgba(15,118,110,.96), rgba(14,165,233,.9)),
                radial-gradient(circle at top right, rgba(255,255,255,.6), transparent 18rem);
            min-height: 280px;
            display: grid;
            align-content: end;
            position: relative;
            overflow: hidden;
        }
        .bubble {
            position: absolute;
            border-radius: 999px;
            background: rgba(255,255,255,.22);
            animation: float 5s ease-in-out infinite;
        }
        .bubble.b1 { width: 74px; height: 74px; top: 32px; left: 28px; }
        .bubble.b2 { width: 44px; height: 44px; top: 108px; right: 62px; animation-delay: .5s; }
        .bubble.b3 { width: 24px; height: 24px; top: 40px; right: 130px; animation-delay: 1s; }
        @keyframes float { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-14px); } }
        .visual-main .big-icon { font-size: 4.8rem; line-height: 1; margin-bottom: 16px; }
        .visual-main h2 { margin: 0 0 8px; font-size: 2rem; letter-spacing: -.05em; }
        .visual-main p { margin: 0; color: rgba(255,255,255,.86); line-height: 1.55; }
        .mini-cards { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .mini-card {
            padding: 18px;
            border-radius: 24px;
            background: rgba(255,255,255,.82);
            border: 1px solid var(--line);
        }
        .mini-card b { display: block; margin-bottom: 6px; }
        .mini-card span { color: var(--muted); font-size: .9rem; line-height: 1.45; }

        section { padding: 68px 0; scroll-margin-top: 92px; }
        .section-head { max-width: 760px; margin-bottom: 28px; }
        .section-head.center { text-align: center; margin: 0 auto 34px; }
        .section-kicker { color: var(--brand); font-weight: 800; letter-spacing: .08em; text-transform: uppercase; font-size: .78rem; }
        h2.section-title {
            margin: 9px 0 12px;
            font-size: clamp(2rem, 3vw, 3.2rem);
            line-height: 1.03;
            letter-spacing: -.055em;
        }
        .section-head p { color: var(--muted); line-height: 1.72; font-size: 1.03rem; margin: 0; }

        .grid-4 { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
        .card {
            background: rgba(255,255,255,.82);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            padding: 22px;
            box-shadow: 0 14px 34px rgba(15,118,110,.07);
        }
        .service-card { min-height: 220px; }
        .icon-box {
            width: 54px;
            height: 54px;
            display: grid;
            place-items: center;
            border-radius: 20px;
            background: var(--surface-2);
            font-size: 1.7rem;
            margin-bottom: 18px;
        }
        .card h3 { margin: 0 0 10px; font-size: 1.18rem; letter-spacing: -.025em; }
        .card p { margin: 0; color: var(--muted); line-height: 1.62; }

        .split-band {
            display: grid;
            grid-template-columns: .95fr 1.05fr;
            gap: 22px;
            align-items: stretch;
        }
        .dark-panel {
            padding: 30px;
            border-radius: 34px;
            color: white;
            background: linear-gradient(145deg, var(--brand-dark), #083f3c);
            box-shadow: var(--shadow);
        }
        .dark-panel h2 { margin: 0 0 12px; font-size: clamp(1.9rem, 3vw, 3rem); line-height: 1.04; letter-spacing: -.05em; }
        .dark-panel p { color: rgba(255,255,255,.76); line-height: 1.68; margin: 0 0 20px; }
        .checks { display: grid; gap: 12px; margin-top: 18px; }
        .check { display: flex; gap: 10px; align-items: flex-start; color: rgba(255,255,255,.9); }
        .check span:first-child { color: #99f6e4; }

        .steps { display: grid; gap: 14px; }
        .step {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 14px;
            padding: 18px;
            border-radius: 24px;
            background: rgba(255,255,255,.82);
            border: 1px solid var(--line);
        }
        .num {
            width: 42px;
            height: 42px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            color: white;
            background: linear-gradient(135deg, var(--brand), var(--blue));
            font-weight: 800;
        }
        .step b { display: block; margin-bottom: 5px; }
        .step small { color: var(--muted); line-height: 1.5; font-size: .93rem; }

        .pricing-wrap {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 20px;
            align-items: start;
            max-width: 920px;
            margin: 0 auto;
        }
        .price-box {
            border-radius: 34px;
            overflow: hidden;
            background: rgba(255,255,255,.88);
            border: 1px solid var(--line);
            box-shadow: 0 16px 38px rgba(15,118,110,.08);
        }
        .price-title {
            padding: 22px 22px 16px;
            background: linear-gradient(135deg, rgba(204,251,241,.85), rgba(240,249,255,.8));
            border-bottom: 1px solid var(--line);
        }
        .price-title h3 { margin: 0 0 6px; font-size: 1.35rem; letter-spacing: -.035em; }
        .price-title p { color: var(--muted); margin: 0; line-height: 1.5; font-size: .94rem; }
        .price-list { display: grid; }
        .price-row {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 14px;
            padding: 16px 20px;
            border-bottom: 1px solid rgba(15,118,110,.09);
        }
        .price-row:last-child { border-bottom: 0; }
        .price-row b { display: block; font-size: .98rem; margin-bottom: 4px; }
        .price-row span { display: block; color: var(--muted); font-size: .86rem; line-height: 1.4; }
        .price-value {
            color: var(--brand-dark);
            font-weight: 800;
            white-space: nowrap;
            align-self: center;
            text-align: right;
        }
        .notice {
            margin-top: 18px;
            padding: 16px 18px;
            border-radius: 22px;
            background: rgba(255,255,255,.74);
            border: 1px dashed rgba(15,118,110,.28);
            color: #4b625f;
            line-height: 1.62;
            font-size: .94rem;
        }

        .package-card { display: grid; gap: 16px; }
        .package-card .price { font-size: 2rem; letter-spacing: -.05em; font-weight: 800; color: var(--brand-dark); }
        .package-card ul { margin: 0; padding: 0; list-style: none; display: grid; gap: 10px; }
        .package-card li { color: #425a57; display: flex; gap: 8px; align-items: flex-start; }
        .package-card li::before { content: '✓'; color: var(--brand); font-weight: 800; }

        .cta {
            padding: 40px;
            border-radius: 40px;
            background:
                linear-gradient(135deg, rgba(15,118,110,.96), rgba(14,165,233,.92)),
                radial-gradient(circle at top right, rgba(255,255,255,.32), transparent 20rem);
            color: white;
            overflow: hidden;
            position: relative;
            box-shadow: var(--shadow);
        }
        .cta::after {
            content: "";
            position: absolute;
            inset: -80px -140px auto auto;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: rgba(255,255,255,.18);
        }
        .cta-inner { position: relative; z-index: 1; display: grid; grid-template-columns: 1fr auto; gap: 22px; align-items: center; }
        .cta h2 { margin: 0 0 10px; font-size: clamp(2rem, 3.5vw, 3.3rem); line-height: 1; letter-spacing: -.06em; }
        .cta p { margin: 0; color: rgba(255,255,255,.82); line-height: 1.6; max-width: 760px; }
        .cta .btn { background: white; color: var(--brand-dark); box-shadow: 0 18px 34px rgba(8,63,60,.18); }

        .faq { display: grid; gap: 12px; max-width: 920px; margin: 0 auto; }
        details {
            background: rgba(255,255,255,.86);
            border: 1px solid var(--line);
            border-radius: 22px;
            padding: 18px 20px;
        }
        summary { cursor: pointer; font-weight: 800; letter-spacing: -.02em; }
        details p { color: var(--muted); line-height: 1.62; margin: 12px 0 0; }

        footer {
            padding: 36px 0 98px;
            color: #58706d;
            border-top: 1px solid var(--line);
            background: rgba(255,255,255,.5);
        }
        .footer-grid {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
        }
        .footer-links { display: flex; gap: 12px; flex-wrap: wrap; }
        .floating-whats {
            position: fixed;
            right: 18px;
            bottom: 18px;
            z-index: 50;
            min-height: 56px;
            padding-inline: 20px;
            box-shadow: 0 18px 38px rgba(15,118,110,.28);
        }

        @media (max-width: 1040px) {
            .hero-grid, .split-band, .cta-inner { grid-template-columns: 1fr; }
            .hero-card { min-height: auto; }
            .grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .grid-3 { grid-template-columns: 1fr; }
            .nav-links { display: none; }
            .cta-inner { text-align: left; }
        }
        @media (max-width: 680px) {
            .container { width: min(100% - 22px, var(--max)); }
            .nav { min-height: 70px; }
            .brand-mark { width: 90px; height: 90px; }
            .brand-title strong { font-size: .98rem; }
            .brand-title span { max-width: 170px; }
            .nav > .btn { padding: 10px 12px; min-height: 42px; font-size: .9rem; }
            .hero { padding: 44px 0 34px; }
            .hero-actions .btn { width: 100%; }
            .trust-row { grid-template-columns: 1fr; }
            .hero-card { border-radius: 28px; padding: 14px; }
            .visual-main { border-radius: 24px; padding: 20px; min-height: 240px; }
            .visual-main .big-icon { font-size: 3.5rem; }
            .mini-cards { grid-template-columns: 1fr; }
            section { padding: 46px 0; }
            .grid-4 { grid-template-columns: 1fr; }
            .card { padding: 19px; border-radius: 24px; }
            .dark-panel { padding: 24px; border-radius: 28px; }
            .price-row { grid-template-columns: 1fr; gap: 8px; }
            .price-value { text-align: left; }
            .cta { padding: 26px 22px; border-radius: 30px; }
            footer { padding-bottom: 116px; }
            .floating-whats { left: 12px; right: 12px; justify-content: center; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="container nav">
            <a class="brand" href="#inicio" aria-label="<?= htmlspecialchars($empresaNome) ?>">
                <span class="brand-mark"><img src="marca_dry_clean.png" alt="<?= htmlspecialchars($empresaNome) ?>"></span>
                <span class="brand-title">
                    <strong><?= htmlspecialchars($empresaNome) ?></strong>
                    <span><?= htmlspecialchars($empresaSlogan) ?></span>
                </span>
            </a>
            <nav class="nav-links" aria-label="Navegação principal">
                <a href="#servicos">Serviços</a>
                <a href="#como-funciona">Como funciona</a>
                <a href="#precos">Valores</a>
                <a href="#planos">Pacotes</a>
                <a href="#duvidas">Dúvidas</a>
            </nav>
            <a class="btn btn-primary" href="<?= htmlspecialchars($whatsappLink) ?>" target="_blank" rel="noopener">Orçamento</a>
        </div>
    </header>

    <main id="inicio">
        <section class="hero">
            <div class="container hero-grid">
                <div>
                    <span class="eyebrow">🧼 Cuidado profissional para estofados e ambientes</span>
                    <h1>Mais limpeza, conforto e confiança para sua casa ou empresa.</h1>
                    <p class="lead">
                        A <?= htmlspecialchars($empresaNome) ?> oferece higienização de sofás, colchões, poltronas, cadeiras, puffs
                        e impermeabilização de estofados com atendimento agendado, avaliação do tecido e orçamento transparente.
                    </p>
                    <div class="hero-actions">
                        <a class="btn btn-primary" href="<?= htmlspecialchars($whatsappLink) ?>" target="_blank" rel="noopener">💬 Solicitar orçamento</a>
                        <a class="btn btn-secondary" href="#precos">Ver valores referenciais</a>
                    </div>
                    <div class="trust-row" aria-label="Diferenciais">
                        <div class="trust-item"><strong>Domicílio</strong><span>Atendimento agendado no local</span></div>
                        <div class="trust-item"><strong>Estofados</strong><span>Sofás, colchões, cadeiras e puffs</span></div>
                        <div class="trust-item"><strong>Orçamento</strong><span>Valores claros por item ou serviço</span></div>
                    </div>
                </div>
                <div class="hero-card" aria-label="Destaques visuais">
                    <div class="clean-visual">
                        <div class="visual-main">
                            <span class="bubble b1"></span>
                            <span class="bubble b2"></span>
                            <span class="bubble b3"></span>
                            <div class="big-icon">🛋️</div>
                            <h2>Sofás, colchões e estofados sempre bem cuidados.</h2>
                            <p>Atendimento residencial e comercial com avaliação do tecido, nível de sujeira, manchas e condições de secagem.</p>
                        </div>
                        <div class="mini-cards">
                            <div class="mini-card"><b>Limpeza técnica</b><span>Indicação do processo adequado para cada tecido.</span></div>
                            <div class="mini-card"><b>Atendimento no local</b><span>Mais praticidade para casas, apartamentos e empresas.</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="servicos">
            <div class="container">
                <div class="section-head center">
                    <span class="section-kicker">Serviços</span>
                    <h2 class="section-title">Higienização profissional de sofás, colchões e estofados.</h2>
                    <p>Uma operação focada em conservação, limpeza, remoção de odores e cuidado com tecidos residenciais e comerciais.</p>
                </div>
                <div class="grid-4">
                    <?php foreach ($servicosEstofados as $item): ?>
                        <article class="card service-card">
                            <div class="icon-box"><?= $item['icon'] ?></div>
                            <h3><?= htmlspecialchars($item['titulo']) ?></h3>
                            <p><?= htmlspecialchars($item['texto']) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section id="beneficios">
            <div class="container split-band">
                <div class="dark-panel">
                    <span class="section-kicker" style="color:#99f6e4">Diferenciais</span>
                    <h2>Atendimento técnico para estofados residenciais e comerciais.</h2>
                    <p>
                        Ideal para remover sujeiras acumuladas, odores, poeira e resíduos do uso diário. O serviço é indicado para residências,
                        escritórios, clínicas, salões, recepções, hotéis, pousadas e ambientes comerciais.
                    </p>
                    <div class="checks">
                        <div class="check"><span>✓</span><span>Avaliação do tipo de tecido antes do serviço.</span></div>
                        <div class="check"><span>✓</span><span>Processo de higienização com baixa umidade quando aplicável.</span></div>
                        <div class="check"><span>✓</span><span>Opção de impermeabilização para tecidos compatíveis.</span></div>
                        <div class="check"><span>✓</span><span>Atendimento agendado para residências e empresas.</span></div>
                    </div>
                </div>
                <div class="grid-4" style="grid-template-columns: repeat(2, minmax(0,1fr));">
                    <?php foreach ($beneficios as $item): ?>
                        <article class="card service-card">
                            <div class="icon-box"><?= $item['icon'] ?></div>
                            <h3><?= htmlspecialchars($item['titulo']) ?></h3>
                            <p><?= htmlspecialchars($item['texto']) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section id="como-funciona">
            <div class="container split-band">
                <div class="section-head">
                    <span class="section-kicker">Como funciona</span>
                    <h2 class="section-title">Atendimento simples, organizado e sem complicação.</h2>
                    <p>O cliente chama no WhatsApp, informa os itens ou envia fotos, recebe a estimativa e agenda a visita técnica.</p>
                </div>
                <div class="steps">
                    <div class="step"><div class="num">1</div><div><b>Solicitação pelo WhatsApp</b><small>O cliente informa o item desejado e envia fotos quando necessário.</small></div></div>
                    <div class="step"><div class="num">2</div><div><b>Avaliação e orçamento</b><small>A equipe confirma tecido, tamanho, manchas, odores, acesso ao local e necessidade de tratamento extra.</small></div></div>
                    <div class="step"><div class="num">3</div><div><b>Atendimento no local</b><small>Sofás, colchões, cadeiras, poltronas e outros estofados são higienizados no endereço combinado.</small></div></div>
                    <div class="step"><div class="num">4</div><div><b>Finalização e orientação</b><small>A equipe informa os cuidados após o serviço e a previsão de secagem conforme o ambiente.</small></div></div>
                </div>
            </div>
        </section>

        <section id="precos">
            <div class="container">
                <div class="section-head center">
                    <span class="section-kicker">Valores referenciais</span>
                    <h2 class="section-title">Tabela comercial com valores.</h2>
                    <p>Os valores abaixo são uma base de mercado. O preço final pode variar conforme tecido, tamanho, volume, manchas, deslocamento, urgência e tratamento solicitado.</p>
                </div>

                <div class="pricing-wrap">
                    <div class="price-box">
                        <div class="price-title">
                            <h3>Higienização de estofados</h3>
                            <p>Sofás, colchões, poltronas, cadeiras, puffs e impermeabilização.</p>
                        </div>
                        <div class="price-list">
                            <?php foreach ($precosEstofados as $linha): ?>
                                <div class="price-row">
                                    <div>
                                        <b><?= htmlspecialchars($linha['servico']) ?></b>
                                        <span><?= htmlspecialchars($linha['descricao']) ?></span>
                                    </div>
                                    <div class="price-value"><?= htmlspecialchars($linha['valor']) ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="notice">
                    <strong>Observação comercial:</strong> para manchas antigas, urina de pet, mofo, odores intensos,
                    tecidos delicados, sofás modulados ou colchões com dois lados, recomenda-se orçamento individual antes da execução.
                </div>
            </div>
        </section>

        <section id="planos">
            <div class="container">
                <div class="section-head center">
                    <span class="section-kicker">Pacotes</span>
                    <h2 class="section-title">Pacotes para residências e empresas.</h2>
                    <p>Além dos serviços avulsos, a DRY CLEANING pode trabalhar com pacotes por ambiente, volume ou recorrência.</p>
                </div>
                <div class="grid-3">
                    <?php foreach ($pacotes as $pacote): ?>
                        <article class="card package-card">
                            <div>
                                <h3><?= htmlspecialchars($pacote['nome']) ?></h3>
                                <p><?= htmlspecialchars($pacote['texto']) ?></p>
                            </div>
                            <div class="price"><?= htmlspecialchars($pacote['preco']) ?></div>
                            <ul>
                                <?php foreach ($pacote['itens'] as $item): ?>
                                    <li><?= htmlspecialchars($item) ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <a class="btn btn-secondary" href="<?= htmlspecialchars($whatsappLink) ?>" target="_blank" rel="noopener">Consultar pacote</a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section>
            <div class="container">
                <div class="cta">
                    <div class="cta-inner">
                        <div>
                            <h2>Quer deixar seus estofados limpos sem complicação?</h2>
                            <p>Fale com a <?= htmlspecialchars($empresaNome) ?> e solicite uma avaliação para sofás, colchões, poltronas, cadeiras ou estofados comerciais.</p>
                        </div>
                        <a class="btn" href="<?= htmlspecialchars($whatsappLink) ?>" target="_blank" rel="noopener">💬 Chamar no WhatsApp</a>
                    </div>
                </div>
            </div>
        </section>

        <section id="duvidas">
            <div class="container">
                <div class="section-head center">
                    <span class="section-kicker">Dúvidas frequentes</span>
                    <h2 class="section-title">Perguntas comuns antes de contratar.</h2>
                </div>
                <div class="faq">
                    <details open>
                        <summary>Os valores da tabela são fixos?</summary>
                        <p>Não. Eles servem como referência comercial. O preço final depende do tecido, tamanho, estado do item, volume, deslocamento e necessidade de tratamentos específicos.</p>
                    </details>
                    <details>
                        <summary>A limpeza de sofá e colchão é feita em domicílio?</summary>
                        <p>Sim. Esse tipo de serviço normalmente é executado no local, com agendamento prévio e avaliação das condições de acesso, tecido e secagem.</p>
                    </details>
                    <details>
                        <summary>Quanto tempo leva para secar um sofá ou colchão?</summary>
                        <p>O tempo de secagem varia conforme tecido, ventilação do ambiente, clima e método utilizado. A equipe informa a previsão após avaliar o item.</p>
                    </details>
                    <details>
                        <summary>Vocês removem qualquer mancha?</summary>
                        <p>Algumas manchas antigas, químicas, tintas, mofo profundo ou urina podem exigir tratamento extra e não têm garantia total de remoção. A avaliação prévia reduz riscos e alinha expectativas.</p>
                    </details>
                    <details>
                        <summary>Atendem empresas?</summary>
                        <p>Sim. É possível criar pacotes para cadeiras, poltronas, recepções, clínicas, escritórios, pousadas, restaurantes, salões e ambientes comerciais.</p>
                    </details>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container footer-grid">
            <div>
                <strong><?= htmlspecialchars($empresaNome) ?></strong><br>
                <span><?= htmlspecialchars($enderecoEmpresa) ?> · <?= htmlspecialchars($emailEmpresa) ?></span>
            </div>
            <div class="footer-links">
                <a href="#servicos">Serviços</a>
                <a href="#precos">Valores</a>
                <a href="<?= htmlspecialchars($instagramUrl) ?>" target="_blank" rel="noopener">Instagram</a>
            </div>
        </div>
    </footer>

    <a class="btn btn-primary floating-whats" href="<?= htmlspecialchars($whatsappLink) ?>" target="_blank" rel="noopener">💬 Orçamento pelo WhatsApp</a>
</body>
</html>
