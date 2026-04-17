<?php

$apiKey     = '24ad43c5';  
$apiData    = null;
$error      = null;
$city       = isset($_GET['city']) ? trim($_GET['city']) : 'São Paulo';

// ── Capitais dos estados brasileiros ────────────────────────
$estados = [
    ['uf' => 'AC', 'nome' => 'Acre',                'capital' => 'Rio Branco'],
    ['uf' => 'AL', 'nome' => 'Alagoas',             'capital' => 'Maceió'],
    ['uf' => 'AM', 'nome' => 'Amazonas',            'capital' => 'Manaus'],
    ['uf' => 'AP', 'nome' => 'Amapá',               'capital' => 'Macapá'],
    ['uf' => 'BA', 'nome' => 'Bahia',               'capital' => 'Salvador'],
    ['uf' => 'CE', 'nome' => 'Ceará',               'capital' => 'Fortaleza'],
    ['uf' => 'DF', 'nome' => 'Distrito Federal',    'capital' => 'Brasília'],
    ['uf' => 'ES', 'nome' => 'Espírito Santo',      'capital' => 'Vitória'],
    ['uf' => 'GO', 'nome' => 'Goiás',               'capital' => 'Goiânia'],
    ['uf' => 'MA', 'nome' => 'Maranhão',            'capital' => 'São Luís'],
    ['uf' => 'MG', 'nome' => 'Minas Gerais',        'capital' => 'Belo Horizonte'],
    ['uf' => 'MS', 'nome' => 'Mato Grosso do Sul',  'capital' => 'Campo Grande'],
    ['uf' => 'MT', 'nome' => 'Mato Grosso',         'capital' => 'Cuiabá'],
    ['uf' => 'PA', 'nome' => 'Pará',                'capital' => 'Belém'],
    ['uf' => 'PB', 'nome' => 'Paraíba',             'capital' => 'João Pessoa'],
    ['uf' => 'PE', 'nome' => 'Pernambuco',          'capital' => 'Recife'],
    ['uf' => 'PI', 'nome' => 'Piauí',               'capital' => 'Teresina'],
    ['uf' => 'PR', 'nome' => 'Paraná',              'capital' => 'Curitiba'],
    ['uf' => 'RJ', 'nome' => 'Rio de Janeiro',      'capital' => 'Rio de Janeiro'],
    ['uf' => 'RN', 'nome' => 'Rio Grande do Norte', 'capital' => 'Natal'],
    ['uf' => 'RO', 'nome' => 'Rondônia',            'capital' => 'Porto Velho'],
    ['uf' => 'RR', 'nome' => 'Roraima',             'capital' => 'Boa Vista'],
    ['uf' => 'RS', 'nome' => 'Rio Grande do Sul',   'capital' => 'Porto Alegre'],
    ['uf' => 'SC', 'nome' => 'Santa Catarina',      'capital' => 'Florianópolis'],
    ['uf' => 'SE', 'nome' => 'Sergipe',             'capital' => 'Aracaju'],
    ['uf' => 'SP', 'nome' => 'São Paulo',           'capital' => 'São Paulo'],
    ['uf' => 'TO', 'nome' => 'Tocantins',           'capital' => 'Palmas'],
];

if (!empty($city)) {
    $cityEncoded = urlencode($city);
    $url = "https://api.hgbrasil.com/weather?key={$apiKey}&city_name={$cityEncoded}&format=json-cors";

    $context = stream_context_create([
        'http' => ['timeout' => 8]
    ]);

    $response = @file_get_contents($url, false, $context);

    if ($response === false) {
        $error = 'Não foi possível conectar à API. Verifique sua chave ou a cidade.';
    } else {
        $json = json_decode($response, true);
        if (isset($json['results'])) {
            $apiData = $json['results'];
        } else {
            $error = 'Cidade não encontrada ou chave de API inválida.';
        }
    }
}

// ── Lógica de cor por temperatura ──────────────────────────
$tempClass  = 'cold';
$tempLabel  = 'Ameno';
$tempIcon   = 'fa-snowflake';

if ($apiData) {
    $temp = (float) $apiData['temp'];
    if ($temp > 30) {
        $tempClass = 'hot';
        $tempLabel = 'Quente';
        $tempIcon  = 'fa-sun';
    }
}

// ── Helper: ícone por condição ──────────────────────────────
function weatherIcon(string $condition): string {
    $map = [
        'storm'           => 'fa-cloud-bolt',
        'snow'            => 'fa-snowflake',
        'hail'            => 'fa-cloud-hail-mixed',
        'fog'             => 'fa-smog',
        'drizzle'         => 'fa-cloud-drizzle',
        'rain'            => 'fa-cloud-rain',
        'clear_day'       => 'fa-sun',
        'clear_night'     => 'fa-moon',
        'cloud'           => 'fa-cloud',
        'cloudly_day'     => 'fa-cloud-sun',
        'cloudly_night'   => 'fa-cloud-moon',
        'none_day'        => 'fa-sun',
        'none_night'      => 'fa-moon-stars',
    ];
    return $map[$condition] ?? 'fa-cloud-question';
}

// ── Helper: ícone por dia da semana ────────────────────────
function dayTranslate(string $day): string {
    $map = [
        'Sunday'    => 'Dom', 'Monday'    => 'Seg', 'Tuesday'  => 'Ter',
        'Wednesday' => 'Qua', 'Thursday'  => 'Qui', 'Friday'   => 'Sex',
        'Saturday'  => 'Sáb',
    ];
    return $map[$day] ?? $day;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClimaDash — Inteligência Climática</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;1,9..40,300&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome 6 Free -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
    /* ── Tokens de design (Atualizados para Azul Claro/Moderno) ── */
    :root {
        --font-display : 'Syne', sans-serif;
        --font-body    : 'DM Sans', sans-serif;

        /* Cores Base */
        --bg           : #f0f4f9; /* Azul esbranquiçado moderno */
        --surface      : #ffffff;
        --surface-2    : #e2e8f0;
        --border       : rgba(0, 100, 255, 0.08);
        --text-primary : #1e293b; /* Azul marinho profundo para leitura */
        --text-muted   : #64748b;

        /* Estado Quente (Suavizado) */
        --hot-bg       : #fff7ed;
        --hot-glow     : #fb923c;
        --hot-accent   : #f97316;
        --hot-soft     : rgba(249, 115, 22, 0.1);

        /* Estado Frio (Azul Claro Vibrante) */
        --cold-bg      : #eff6ff;
        --cold-glow    : #60a5fa;
        --cold-accent  : #3b82f6; /* Azul modernista */
        --cold-soft    : rgba(59, 130, 246, 0.1);

        --radius       : 1.5rem;
        --radius-sm    : 1rem;
        --shadow       : 0 10px 25px -5px rgba(0, 0, 0, 0.05);
    }

    /* ── Reset / Base ───────────────────────────────────── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        font-family     : var(--font-body);
        background-color: var(--bg);
        color           : var(--text-primary);
        min-height      : 100vh;
        padding-bottom  : 3rem;
    }

    /* ── Noise texture overlay (Ajustado para o fundo claro) ── */
    body::before {
        content : '';
        position: fixed;
        inset   : 0;
        background: url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.02'/%3E%3C/svg%3E");
        pointer-events: none;
        z-index : 0;
    }

    /* ── Header ─────────────────────────────────────────── */
    .dash-header {
        background   : rgba(255, 255, 255, 0.8);
        border-bottom: 1px solid var(--border);
        padding      : 1.1rem 0;
        position     : sticky;
        top          : 0;
        z-index      : 100;
        backdrop-filter: blur(12px);
    }

    .brand {
        font-family: var(--font-display);
        font-weight: 800;
        font-size  : 1.35rem;
        letter-spacing: -.03em;
        color      : var(--text-primary);
        text-decoration: none;
    }

    .brand span {
        color: var(--cold-accent);
    }

    /* ── Search form ─────────────────────────────────────── */
    .search-wrap {
        position: relative;
        max-width: 380px;
        width: 100%;
    }

    .search-wrap i {
        position : absolute;
        left     : 1.2rem;
        top      : 50%;
        transform: translateY(-50%);
        color    : var(--text-muted);
        font-size: .9rem;
        pointer-events: none;
    }

    .search-input {
        background   : var(--surface);
        border       : 1px solid var(--border);
        border-radius: 3rem;
        color        : var(--text-primary);
        padding      : .7rem 1rem .7rem 2.8rem;
        font-family  : var(--font-body);
        font-size    : .9rem;
        width        : 100%;
        transition   : all .2s;
        box-shadow   : var(--shadow);
    }

    .search-input:focus {
        outline     : none;
        border-color: var(--cold-accent);
        box-shadow  : 0 0 0 4px rgba(59, 130, 246, 0.1);
    }

    .search-input::placeholder { color: var(--text-muted); }

    .btn-search {
        background   : var(--cold-accent);
        color        : #fff;
        border       : none;
        border-radius: 3rem;
        padding      : .7rem 1.6rem;
        font-family  : var(--font-display);
        font-weight  : 700;
        font-size    : .85rem;
        cursor       : pointer;
        transition   : all .2s;
        white-space  : nowrap;
        box-shadow   : 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .btn-search:hover { opacity: .9; transform: translateY(-1px); box-shadow: 0 6px 15px rgba(59, 130, 246, 0.4); }

    /* ── Hero temp card ──────────────────────────────────── */
    .hero-card {
        border-radius   : var(--radius);
        border          : 1px solid var(--surface);
        overflow        : hidden;
        position        : relative;
        padding         : 3rem 2.5rem;
        transition      : transform .3s;
        box-shadow      : 0 20px 40px -15px rgba(0, 0, 0, 0.05);
    }

    .hero-card::after {
        content : '';
        position: absolute;
        inset   : 0;
        background: radial-gradient(circle at 80% 20%, var(--glow-color, transparent) 0%, transparent 60%);
        pointer-events: none;
    }

    .hero-card.hot  { background: linear-gradient(135deg, #fff, var(--hot-bg)); --glow-color: rgba(249, 115, 22, 0.15); }
    .hero-card.cold { background: linear-gradient(135deg, #fff, var(--cold-bg)); --glow-color: rgba(59, 130, 246, 0.15); }

    .temp-number {
        font-family  : var(--font-display);
        font-size    : clamp(4.5rem, 12vw, 7.5rem);
        font-weight  : 800;
        line-height  : 1;
        letter-spacing: -.05em;
    }

    .hot  .temp-number { color: var(--hot-accent); }
    .cold .temp-number { color: var(--cold-accent); }

    .temp-unit {
        font-size  : 2.2rem;
        font-weight: 300;
        opacity    : .7;
        vertical-align: super;
    }

    .temp-badge {
        display    : inline-flex;
        align-items: center;
        gap        : .4rem;
        font-size  : .78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .1em;
        padding    : .4rem 1rem;
        border-radius: 2rem;
        margin-bottom: 1rem;
    }

    .hot  .temp-badge { background: var(--hot-soft);  color: var(--hot-accent); }
    .cold .temp-badge { background: var(--cold-soft); color: var(--cold-accent); }

    .city-name {
        font-family  : var(--font-display);
        font-size    : clamp(1.8rem, 4vw, 2.5rem);
        font-weight: 800;
        letter-spacing: -.03em;
        line-height  : 1.1;
    }

    .weather-desc {
        color    : var(--text-muted);
        font-size: 1rem;
        font-weight: 500;
        margin-top: .5rem;
    }

    .hero-icon {
        font-size  : clamp(5rem, 12vw, 8rem);
        opacity    : .8;
        position   : absolute;
        right      : 2.5rem;
        top        : 50%;
        transform  : translateY(-50%);
        filter: drop-shadow(0 10px 15px rgba(0,0,0,0.05));
    }

    .hot  .hero-icon { color: var(--hot-accent); }
    .cold .hero-icon { color: var(--cold-accent); }

    /* ── Stat cards ──────────────────────────────────────── */
    .stat-card {
        background   : var(--surface);
        border       : 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding      : 1.5rem;
        display      : flex;
        flex-direction: column;
        gap          : .8rem;
        transition   : all .3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow   : var(--shadow);
    }

    .stat-card:hover {
        border-color: var(--cold-accent);
        transform   : translateY(-5px);
        box-shadow  : 0 15px 30px -10px rgba(0, 0, 0, 0.1);
    }

    .stat-icon {
        width        : 2.8rem;
        height       : 2.8rem;
        border-radius: .8rem;
        background   : var(--cold-soft);
        color        : var(--cold-accent);
        display      : flex;
        align-items  : center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .stat-label {
        font-size  : .75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .1em;
        color      : var(--text-muted);
    }

    .stat-value {
        font-family: var(--font-display);
        font-size  : 1.8rem;
        font-weight: 800;
        color      : var(--text-primary);
    }

    /* ── Forecast strip ──────────────────────────────────── */
    .forecast-strip {
        display       : grid;
        grid-template-columns: repeat(3, 1fr);
        gap           : 1.25rem;
    }

    .forecast-card {
        background   : var(--surface);
        border       : 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding      : 1.5rem 1rem;
        text-align   : center;
        transition   : all .3s ease;
        box-shadow   : var(--shadow);
    }

    .forecast-card:hover {
        border-color: var(--cold-accent);
        transform   : scale(1.02);
    }

    .forecast-day {
        font-family  : var(--font-display);
        font-size    : .75rem;
        font-weight  : 700;
        color        : var(--text-muted);
        margin-bottom: .75rem;
    }

    .forecast-icon {
        font-size    : 2rem;
        margin-bottom: .75rem;
        color        : var(--cold-accent);
    }

    /* ── Footer / Outros ─────────────────────────────────── */
    .section-label {
        color: var(--text-primary);
        opacity: 0.8;
    }

    .dash-footer {
        color: var(--text-muted);
        border-top: 1px solid var(--border);
    }

    @media (max-width: 576px) {
        .forecast-strip { gap: 0.75rem; }
        .hero-card { padding: 2rem 1.5rem; }
    }

    /* ── Painel de Estados ───────────────────────────────── */
    .states-panel {
        background   : var(--surface);
        border       : 1px solid var(--border);
        border-radius: var(--radius);
        padding      : 1.5rem;
        box-shadow   : var(--shadow);
    }

    .states-panel-title {
        font-family   : var(--font-display);
        font-size     : .75rem;
        font-weight   : 700;
        text-transform: uppercase;
        letter-spacing: .12em;
        color         : var(--text-muted);
        margin-bottom : 1rem;
        display       : flex;
        align-items   : center;
        gap           : .5rem;
    }

    .states-grid {
        display              : grid;
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        gap                  : .5rem;
    }

    .state-btn {
        display      : flex;
        align-items  : center;
        gap          : .45rem;
        background   : var(--surface-2);
        border       : 1px solid transparent;
        border-radius: .75rem;
        padding      : .55rem .85rem;
        font-family  : var(--font-body);
        font-size    : .78rem;
        font-weight  : 500;
        color        : var(--text-primary);
        cursor       : pointer;
        transition   : all .2s;
        text-decoration: none;
        white-space  : nowrap;
        overflow     : hidden;
        text-overflow: ellipsis;
    }

    .state-btn .uf-badge {
        background    : var(--cold-soft);
        color         : var(--cold-accent);
        font-weight   : 800;
        font-size     : .65rem;
        padding       : .15rem .4rem;
        border-radius : .4rem;
        letter-spacing: .05em;
        flex-shrink   : 0;
    }

    .state-btn:hover {
        background  : var(--cold-soft);
        border-color: var(--cold-accent);
        color       : var(--cold-accent);
        transform   : translateY(-2px);
        box-shadow  : 0 4px 12px rgba(59, 130, 246, 0.15);
    }

    .state-btn.active {
        background  : var(--cold-accent);
        color       : #fff;
        border-color: var(--cold-accent);
    }

    .state-btn.active .uf-badge {
        background: rgba(255,255,255,0.25);
        color     : #fff;
    }
</style>
</head>
<body>

<!-- ══════════════════════════════════════════════
     HEADER
══════════════════════════════════════════════ -->
<header class="dash-header">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">

            <a class="brand" href="index.php">
                Clima<span>Dash</span>
            </a>

            <form method="GET" action="index.php" class="d-flex align-items-center gap-2 flex-grow-1 justify-content-end" style="max-width:500px">
                <div class="search-wrap">
                    <i class="fa fa-magnifying-glass"></i>
                    <input
                        class="search-input"
                        type="text"
                        name="city"
                        placeholder="Ex: Curitiba, Rio de Janeiro…"
                        value="<?= htmlspecialchars($city) ?>"
                        autocomplete="off"
                        required
                    >
                </div>
                <button type="submit" class="btn-search">
                    <i class="fa fa-location-dot me-1"></i> Buscar
                </button>
            </form>

        </div>
    </div>
</header>

<!-- ══════════════════════════════════════════════
     PAINEL DE ESTADOS
══════════════════════════════════════════════ -->
<div class="container mt-3" style="position:relative; z-index:1;">
    <div class="states-panel">
        <div class="states-panel-title">
            <i class="fa fa-map-location-dot"></i>
            Capitais dos Estados — clique para ver o clima
        </div>
        <div class="states-grid">
            <?php foreach ($estados as $estado): ?>
            <a href="index.php?city=<?= urlencode($estado['capital']) ?>"
               class="state-btn <?= ($city === $estado['capital']) ? 'active' : '' ?>"
               title="<?= htmlspecialchars($estado['nome']) ?> — <?= htmlspecialchars($estado['capital']) ?>">
                <span class="uf-badge"><?= $estado['uf'] ?></span>
                <?= htmlspecialchars($estado['capital']) ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════════
     CONTEÚDO PRINCIPAL
══════════════════════════════════════════════ -->
<main class="container mt-4" style="position:relative; z-index:1;">

    <?php if ($error): ?>
    <!-- ── Erro ─────────────────────────────────────────── -->
    <div class="dash-alert fade-up">
        <i class="fa fa-triangle-exclamation fa-lg"></i>
        <span><?= htmlspecialchars($error) ?></span>
    </div>

    <?php elseif ($apiData): ?>

    <!-- ══════════════════════════════════════════
         HERO: temperatura + cidade
    ══════════════════════════════════════════ -->
    <div class="hero-card <?= $tempClass ?> fade-up mb-4">

        <i class="fa <?= weatherIcon($apiData['condition_slug']) ?> hero-icon"></i>

        <div class="temp-badge">
            <i class="fa <?= $tempIcon ?>"></i>
            <?= $tempLabel ?>
        </div>

        <div class="d-flex align-items-flex-start gap-4 flex-wrap">
            <div>
                <div class="temp-number">
                    <?= round($apiData['temp']) ?><span class="temp-unit">°C</span>
                </div>
            </div>
            <div class="my-auto">
                <div class="city-name"><?= htmlspecialchars($apiData['city']) ?></div>
                <div class="weather-desc">
                    <i class="fa <?= weatherIcon($apiData['condition_slug']) ?> me-1"></i>
                    <?= htmlspecialchars($apiData['description']) ?>
                </div>
                <div class="weather-desc mt-1">
                    <i class="fa fa-clock me-1"></i>
                    Atualizado: <?= htmlspecialchars($apiData['time'] ?? '—') ?>
                </div>
            </div>
        </div>

    </div>

    <!-- ══════════════════════════════════════════
         MÓDULO A: Estatísticos (4 widgets)
    ══════════════════════════════════════════ -->
    <p class="section-label">
        <i class="fa fa-gauge-high"></i> Indicadores
    </p>

    <div class="row g-3 mb-4">

        <!-- Temperatura Atual -->
        <div class="col-6 col-md-3 fade-up delay-1">
            <div class="stat-card">
                <div class="stat-icon <?= $tempClass == 'hot' ? '' : '' ?>"
                     style="background:<?= $tempClass == 'hot' ? 'var(--hot-soft)' : 'var(--cold-soft)' ?>; color:<?= $tempClass == 'hot' ? 'var(--hot-accent)' : 'var(--cold-accent)' ?>">
                    <i class="fa fa-thermometer-half"></i>
                </div>
                <div class="stat-label">Temperatura</div>
                <div class="stat-value" style="color:<?= $tempClass == 'hot' ? 'var(--hot-accent)' : 'var(--cold-accent)' ?>">
                    <?= round($apiData['temp']) ?>°C
                </div>
                <div class="stat-sub">Sensação <?= round($apiData['feels_like'] ?? $apiData['temp']) ?>°C</div>
            </div>
        </div>

        <!-- Umidade -->
        <div class="col-6 col-md-3 fade-up delay-2">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fa fa-droplet"></i>
                </div>
                <div class="stat-label">Umidade</div>
                <div class="stat-value"><?= htmlspecialchars($apiData['humidity']) ?>%</div>
                <div class="stat-sub">Relativa do ar</div>
            </div>
        </div>

        <!-- Vento -->
        <div class="col-6 col-md-3 fade-up delay-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fa fa-wind"></i>
                </div>
                <div class="stat-label">Vento</div>
                <div class="stat-value"><?= htmlspecialchars($apiData['wind_speedy']) ?></div>
                <div class="stat-sub">
                    Direção: <?= htmlspecialchars($apiData['wind_cardinal'] ?? '—') ?>
                </div>
            </div>
        </div>

        <!-- Descrição do céu -->
        <div class="col-6 col-md-3 fade-up delay-4">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fa <?= weatherIcon($apiData['condition_slug']) ?>"></i>
                </div>
                <div class="stat-label">Condição</div>
                <div class="stat-value" style="font-size:1.1rem; line-height:1.3">
                    <?= htmlspecialchars($apiData['description']) ?>
                </div>
                <div class="stat-sub">
                    Nuvens: <?= htmlspecialchars($apiData['cloudiness'] ?? '—') ?>
                </div>
            </div>
        </div>

    </div>

    <!-- ══════════════════════════════════════════
         MÓDULO B: Previsão dos próximos 3 dias
    ══════════════════════════════════════════ -->
    <?php if (!empty($apiData['forecast'])): ?>
    <p class="section-label">
        <i class="fa fa-calendar-days"></i> Previsão — Próximos dias
    </p>

    <div class="forecast-strip fade-up mb-4">
        <?php
        $forecast = array_slice($apiData['forecast'], 0, 3);
        foreach ($forecast as $day):
            $fIcon = 'fa-cloud'; // ícone genérico (API forecast não traz condition_slug)
            // Inferir ícone pelo campo "description" se disponível
            $desc  = strtolower($day['description'] ?? '');
            if (str_contains($desc, 'chuva') || str_contains($desc, 'rain'))       $fIcon = 'fa-cloud-rain';
            elseif (str_contains($desc, 'trovoada') || str_contains($desc, 'storm')) $fIcon = 'fa-cloud-bolt';
            elseif (str_contains($desc, 'sol') || str_contains($desc, 'clear'))     $fIcon = 'fa-sun';
            elseif (str_contains($desc, 'nublado') || str_contains($desc, 'cloud')) $fIcon = 'fa-cloud';
            elseif (str_contains($desc, 'garoa') || str_contains($desc, 'drizzle')) $fIcon = 'fa-cloud-drizzle';
        ?>
        <div class="forecast-card">
            <div class="forecast-day"><?= dayTranslate($day['weekday']) ?></div>
            <div class="forecast-icon">
                <i class="fa <?= $fIcon ?>"></i>
            </div>
            <div class="forecast-max"><?= round($day['max']) ?>°</div>
            <div class="forecast-min">↓ <?= round($day['min']) ?>°</div>
            <?php if (!empty($day['description'])): ?>
            <div class="weather-desc mt-2" style="font-size:.74rem">
                <?= htmlspecialchars($day['description']) ?>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- ══════════════════════════════════════════
         DETALHES EXTRAS
    ══════════════════════════════════════════ -->
    <p class="section-label">
        <i class="fa fa-circle-info"></i> Dados do Dia
    </p>

    <div class="row g-3 fade-up">
        <?php
        $extras = [
            ['label' => 'Nascer do Sol',  'icon' => 'fa-sun',          'value' => $apiData['sunrise']        ?? '—'],
            ['label' => 'Pôr do Sol',     'icon' => 'fa-moon',         'value' => $apiData['sunset']         ?? '—'],
            ['label' => 'Pressão',        'icon' => 'fa-gauge',        'value' => ($apiData['pressure'] ?? '—') . ' mb'],
            ['label' => 'Visibilidade',   'icon' => 'fa-eye',          'value' => ($apiData['visibility'] ?? '—')],
        ];
        foreach ($extras as $i => $e):
        ?>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa <?= $e['icon'] ?>"></i></div>
                <div class="stat-label"><?= $e['label'] ?></div>
                <div class="stat-value" style="font-size:1.2rem"><?= htmlspecialchars($e['value']) ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php else: ?>
    <!-- ── Estado vazio ──────────────────────────────────── -->
    <div class="empty-state fade-up">
        <i class="fa fa-cloud-sun-rain"></i>
        <p>Digite o nome de uma cidade para ver o painel climático.</p>
    </div>
    <?php endif; ?>

</main>

<!-- ══════════════════════════════════════════════
     FOOTER
══════════════════════════════════════════════ -->
<footer class="dash-footer container">
    ClimaDash &mdash; Dados: <a href="https://hgbrasil.com" style="color:var(--cold-accent)">HG Brasil API</a>
    &nbsp;|&nbsp; Layout: Bootstrap 5 &nbsp;|&nbsp; Ícones: Font Awesome 6
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
