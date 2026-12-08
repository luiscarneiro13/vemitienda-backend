@php
    $statusRaw = $survey->status instanceof \BackedEnum
        ? $survey->status->value
        : (string) ($survey->status ?? 'draft');
    $statusKey = strtolower(trim($statusRaw));

    $statusMap = [
        'draft' => ['label' => 'Borrador', 'class' => 'badge-status-draft'],
        'in_progress' => ['label' => 'En progreso', 'class' => 'badge-status-in-progress'],
        'completed' => ['label' => 'Completada', 'class' => 'badge-status-completed'],
        'quoted' => ['label' => 'Presupuestada', 'class' => 'badge-status-quoted'],
    ];
    $statusMeta = $statusMap[$statusKey] ?? [
        'label' => ucfirst(str_replace('_', ' ', $statusRaw ?: 'Sin estado')),
        'class' => 'badge-status-draft',
    ];

    $complexityRaw = $survey->complexity_level instanceof \BackedEnum
        ? $survey->complexity_level->value
        : (string) ($survey->complexity_level ?? '');
    $complexityKey = strtolower(trim($complexityRaw));

    $complexityMap = [
        'basic' => ['label' => 'Básico', 'class' => 'badge-complexity-basic'],
        'basico' => ['label' => 'Básico', 'class' => 'badge-complexity-basic'],
        'básico' => ['label' => 'Básico', 'class' => 'badge-complexity-basic'],
        'intermediate' => ['label' => 'Intermedio', 'class' => 'badge-complexity-intermediate'],
        'intermedio' => ['label' => 'Intermedio', 'class' => 'badge-complexity-intermediate'],
        'advanced' => ['label' => 'Avanzado', 'class' => 'badge-complexity-advanced'],
        'avanzado' => ['label' => 'Avanzado', 'class' => 'badge-complexity-advanced'],
        'enterprise' => ['label' => 'Enterprise', 'class' => 'badge-complexity-enterprise'],
    ];
    $complexityMeta = $complexityKey !== ''
        ? ($complexityMap[$complexityKey] ?? [
            'label' => ucfirst($complexityRaw),
            'class' => 'badge-complexity-intermediate',
        ])
        : null;

    $client = $survey->prospectClient;
    $template = $survey->template;
    $location = collect([$client?->city, $client?->country])
        ->filter(fn ($v) => filled($v))
        ->implode(', ');

    $createdDate = $survey->created_at?->format('d/m/Y H:i');
    $updatedDate = $survey->updated_at?->format('d/m/Y H:i');
    $sectionsList = is_iterable($sections ?? null) ? $sections : [];
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $survey->title ?? 'Resumen de encuesta' }} — ChatPedido</title>
    <style>
        :root {
            --ink: #242034;
            --ink-soft: #3f3852;
            --muted: #665f74;
            --purple: #6135bc;
            --purple-hover: #4c269c;
            --lilac: #eee8fb;
            --lilac-soft: #f6f3fd;
            --paper: #faf9fc;
            --surface: #ffffff;
            --line: #e3deec;
            --line-strong: #d3cbe2;
            --shadow: 0 1px 2px rgba(36, 32, 52, 0.05), 0 8px 24px rgba(36, 32, 52, 0.04);

            --status-draft-bg: #f1eff5;
            --status-draft-fg: #514a61;
            --status-progress-bg: #e7f0fe;
            --status-progress-fg: #1d4ed8;
            --status-completed-bg: #e6f6ee;
            --status-completed-fg: #146c43;
            --status-quoted-bg: #eee8fb;
            --status-quoted-fg: #4c269c;

            --comp-basic-bg: #e6f6ee;
            --comp-basic-fg: #146c43;
            --comp-intermediate-bg: #fff4df;
            --comp-intermediate-fg: #9a5b00;
            --comp-advanced-bg: #fdece8;
            --comp-advanced-fg: #b42318;
            --comp-enterprise-bg: #eee8fb;
            --comp-enterprise-fg: #4c269c;

            --notes-bg: #fffaf0;
            --notes-border: #f3d299;
            --notes-ink: #5c3d0e;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            color-scheme: light;
            -webkit-text-size-adjust: 100%;
        }

        body {
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: var(--paper);
            color: var(--ink);
            line-height: 1.55;
            font-size: 15px;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            padding-bottom: 48px;
        }

        /* Barra superior de acciones */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 30;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--line);
        }

        .topbar-inner {
            max-width: 960px;
            margin: 0 auto;
            padding: 12px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .topbar-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-block-size: 38px;
            min-inline-size: 38px;
            padding: 8px 14px;
            border-radius: 9px;
            border: 1px solid transparent;
            font: inherit;
            font-size: 0.875rem;
            font-weight: 600;
            line-height: 1.2;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
            white-space: nowrap;
        }

        .btn:focus-visible {
            outline: 2px solid var(--purple);
            outline-offset: 2px;
        }

        .btn svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .btn-ghost {
            background: var(--surface);
            border-color: var(--line-strong);
            color: var(--ink);
        }

        .btn-ghost:hover {
            background: var(--paper);
            border-color: var(--purple);
            color: var(--purple);
        }

        .btn-secondary {
            background: var(--lilac-soft);
            border-color: #d8cbf5;
            color: var(--purple-hover);
        }

        .btn-secondary:hover {
            background: var(--lilac);
            border-color: var(--purple);
        }

        .btn-secondary[data-copied] {
            background: var(--status-completed-bg);
            border-color: #9dd8ba;
            color: var(--status-completed-fg);
        }

        .btn-secondary[data-failed] {
            background: var(--comp-advanced-bg);
            border-color: #f3b5a7;
            color: var(--comp-advanced-fg);
        }

        .btn-primary {
            background: var(--purple);
            border-color: var(--purple);
            color: #ffffff;
        }

        .btn-primary:hover {
            background: var(--purple-hover);
            border-color: var(--purple-hover);
        }

        .copy-wrap {
            position: relative;
            display: inline-flex;
            align-items: center;
        }

        .copy-btn .icon-check {
            display: none;
        }

        .copy-btn[data-copied] .icon-copy {
            display: none;
        }

        .copy-btn[data-copied] .icon-check {
            display: inline-block;
        }

        .copy-status {
            position: absolute;
            inset-block-start: calc(100% + 6px);
            inset-inline-end: 0;
            padding: 5px 10px;
            border-radius: 7px;
            background: var(--ink);
            color: #ffffff;
            font-size: 0.78rem;
            font-weight: 600;
            white-space: nowrap;
            pointer-events: none;
            opacity: 0;
            transform: translateY(-2px);
            transition: opacity 0.16s ease, transform 0.16s ease;
            box-shadow: 0 6px 16px rgba(36, 32, 52, 0.18);
        }

        .copy-btn[data-copied] + .copy-status,
        .copy-btn[data-failed] + .copy-status {
            opacity: 1;
            transform: translateY(0);
        }

        .copy-btn[data-failed] + .copy-status {
            background: var(--comp-advanced-fg);
        }

        @media (prefers-reduced-motion: reduce) {
            .btn,
            .copy-status {
                transition: opacity 0.15s ease;
                transform: none;
            }
        }

        /* Contenedor principal del documento */
        .page {
            max-width: 960px;
            margin: 28px auto 0;
            padding: 0 20px;
        }

        .document {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 14px;
            box-shadow: var(--shadow);
            padding: 24px 28px;
        }

        /* Cabecera del documento */
        .doc-header {
            border-top: 4px solid var(--purple);
        }

        .doc-header-top {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
        }

        .brand-lockup {
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .brand-mark {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--purple);
            color: #ffffff;
            font-weight: 800;
            font-size: 0.85rem;
            letter-spacing: -0.02em;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.15;
        }

        .brand-name {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--ink);
            letter-spacing: -0.01em;
        }

        .brand-sub {
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--muted);
        }

        .badges {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 11px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            border: 1px solid transparent;
        }

        .badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
            flex-shrink: 0;
        }

        .badge-status-draft {
            background: var(--status-draft-bg);
            color: var(--status-draft-fg);
        }

        .badge-status-in-progress {
            background: var(--status-progress-bg);
            color: var(--status-progress-fg);
        }

        .badge-status-completed {
            background: var(--status-completed-bg);
            color: var(--status-completed-fg);
        }

        .badge-status-quoted {
            background: var(--status-quoted-bg);
            color: var(--status-quoted-fg);
        }

        .badge-complexity-basic {
            background: var(--comp-basic-bg);
            color: var(--comp-basic-fg);
        }

        .badge-complexity-intermediate {
            background: var(--comp-intermediate-bg);
            color: var(--comp-intermediate-fg);
        }

        .badge-complexity-advanced {
            background: var(--comp-advanced-bg);
            color: var(--comp-advanced-fg);
        }

        .badge-complexity-enterprise {
            background: var(--comp-enterprise-bg);
            color: var(--comp-enterprise-fg);
        }

        .doc-title {
            font-size: clamp(1.35rem, 2.5vw, 1.75rem);
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--ink);
            line-height: 1.25;
            text-wrap: balance;
            margin-bottom: 14px;
        }

        .doc-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 20px;
            padding-top: 14px;
            border-top: 1px solid var(--line);
            font-size: 0.85rem;
            color: var(--muted);
        }

        .doc-meta-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .doc-meta-item strong {
            color: var(--ink-soft);
            font-weight: 600;
        }

        /* Títulos de bloque */
        .block-header {
            display: flex;
            flex-direction: column;
            gap: 4px;
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--line);
        }

        .block-eyebrow {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--purple);
        }

        .block-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--ink);
            letter-spacing: -0.01em;
        }

        .block-description {
            font-size: 0.88rem;
            color: var(--muted);
            margin-top: 2px;
        }

        /* Tarjeta de Cliente Prospecto */
        .client-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px 20px;
        }

        .client-field {
            display: flex;
            flex-direction: column;
            gap: 3px;
            padding: 10px 12px;
            background: var(--paper);
            border: 1px solid var(--line);
            border-radius: 10px;
        }

        .client-label {
            font-size: 0.74rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--muted);
        }

        .client-value {
            font-size: 0.94rem;
            font-weight: 600;
            color: var(--ink);
            word-break: break-word;
        }

        .client-value a {
            color: var(--purple-hover);
            text-decoration: none;
        }

        .client-value a:hover {
            text-decoration: underline;
        }

        .muted-dash {
            color: #9e96ad;
            font-weight: 400;
        }

        /* Secciones de respuestas */
        .qa-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .qa-item {
            display: flex;
            flex-direction: column;
            gap: 6px;
            padding: 13px 15px;
            background: var(--paper);
            border: 1px solid var(--line);
            border-radius: 10px;
            break-inside: avoid;
        }

        .qa-item--wide {
            grid-column: 1 / -1;
        }

        .qa-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--muted);
            line-height: 1.35;
        }

        .qa-value {
            font-size: 0.95rem;
            font-weight: 500;
            color: var(--ink);
            white-space: pre-line;
            word-break: break-word;
        }

        .empty-section {
            padding: 14px 16px;
            border-radius: 10px;
            border: 1px dashed var(--line-strong);
            background: var(--paper);
            color: var(--muted);
            font-size: 0.88rem;
            font-style: italic;
        }

        /* Notas internas para presupuesto */
        .notes-card {
            background: var(--notes-bg);
            border-color: var(--notes-border);
            break-inside: avoid;
        }

        .notes-card .block-header {
            border-bottom-color: var(--notes-border);
        }

        .notes-card .block-eyebrow {
            color: #9a5b00;
        }

        .notes-card .block-title {
            color: var(--notes-ink);
        }

        .notes-body {
            font-size: 0.95rem;
            color: var(--notes-ink);
            white-space: pre-line;
            line-height: 1.65;
            word-break: break-word;
        }

        /* Pie de documento */
        .doc-footer {
            text-align: center;
            font-size: 0.8rem;
            color: var(--muted);
            padding: 8px 0 4px;
        }

        /* Responsivo */
        @media (max-width: 768px) {
            .topbar-inner {
                padding: 10px 14px;
            }

            .topbar-actions {
                width: 100%;
                justify-content: flex-end;
            }

            .page {
                margin-top: 18px;
                padding: 0 14px;
            }

            .card {
                padding: 18px 16px;
                border-radius: 12px;
            }

            .client-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .qa-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 520px) {
            .client-grid {
                grid-template-columns: 1fr;
            }

            .topbar-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .topbar-actions .btn,
            .copy-wrap,
            .copy-wrap .btn {
                width: 100%;
            }
        }

        /* Estilos de impresión / PDF */
        @page {
            size: A4;
            margin: 14mm;
        }

        @media print {
            * {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            body {
                background: #ffffff;
                color: #1a1626;
                font-size: 10.5pt;
                line-height: 1.45;
                padding: 0;
                min-height: auto;
            }

            .topbar,
            .no-print {
                display: none !important;
            }

            .page {
                max-width: 100%;
                margin: 0;
                padding: 0;
            }

            .document {
                gap: 12pt;
            }

            .card {
                box-shadow: none;
                border-radius: 8px;
                padding: 14pt 16pt;
                border-color: #d8d3e3;
            }

            .doc-header,
            .client-card,
            .notes-card {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .section-card {
                break-inside: auto;
            }

            .block-header {
                break-after: avoid;
                page-break-after: avoid;
                margin-bottom: 10pt;
                padding-bottom: 7pt;
            }

            .client-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 8pt 10pt;
            }

            .client-field {
                padding: 7pt 9pt;
                background: #faf9fc;
                break-inside: avoid;
            }

            .qa-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8pt 10pt;
            }

            .qa-item {
                padding: 8pt 10pt;
                background: #faf9fc;
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .client-value a {
                color: inherit;
                text-decoration: none;
            }

            .doc-footer {
                margin-top: 6pt;
                font-size: 8.5pt;
            }
        }
    </style>
</head>
<body>
    <header class="topbar no-print" role="banner">
        <div class="topbar-inner">
            <a href="{{ $backUrl }}" class="btn btn-ghost">
                <span aria-hidden="true">&larr;</span>
                <span>Volver al panel</span>
            </a>

            <div class="topbar-actions">
                <span class="copy-wrap">
                    <button type="button" id="copy-summary-btn" class="btn btn-secondary copy-btn">
                        <svg class="icon-copy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                        </svg>
                        <svg class="icon-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span class="copy-btn-label">Copiar resumen para presupuesto</span>
                    </button>
                    <span class="copy-status" role="status" aria-live="polite"></span>
                </span>

                <button type="button" id="print-summary-btn" class="btn btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="6 9 6 2 18 2 18 9"></polyline>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                        <rect x="6" y="14" width="12" height="8"></rect>
                    </svg>
                    <span>Imprimir / Guardar PDF</span>
                </button>
            </div>
        </div>
    </header>

    <main class="page">
        <article class="document">
            <section class="card doc-header" aria-labelledby="survey-title">
                <div class="doc-header-top">
                    <div class="brand-lockup">
                        <div class="brand-mark" aria-hidden="true">CP</div>
                        <div class="brand-text">
                            <span class="brand-name">ChatPedido</span>
                            <span class="brand-sub">Levantamiento de requerimientos</span>
                        </div>
                    </div>

                    <div class="badges" aria-label="Estado y complejidad">
                        <span class="badge {{ $statusMeta['class'] }}">
                            <span class="badge-dot" aria-hidden="true"></span>
                            {{ $statusMeta['label'] }}
                        </span>

                        @if ($complexityMeta)
                            <span class="badge {{ $complexityMeta['class'] }}">
                                Complejidad: {{ $complexityMeta['label'] }}
                            </span>
                        @endif
                    </div>
                </div>

                <h1 id="survey-title" class="doc-title">
                    {{ $survey->title ?: 'Resumen de encuesta de requerimientos' }}
                </h1>

                <div class="doc-meta">
                    @if ($template?->name)
                        <span class="doc-meta-item">
                            <span>Plantilla:</span>
                            <strong>{{ $template->name }}</strong>
                        </span>
                    @endif

                    @if ($template?->industry)
                        <span class="doc-meta-item">
                            <span>Rubro de plantilla:</span>
                            <strong>{{ $template->industry }}</strong>
                        </span>
                    @endif

                    @if ($createdDate)
                        <span class="doc-meta-item">
                            <span>Fecha de creación:</span>
                            <strong>{{ $createdDate }}</strong>
                        </span>
                    @endif

                    @if ($updatedDate && $updatedDate !== $createdDate)
                        <span class="doc-meta-item">
                            <span>Última actualización:</span>
                            <strong>{{ $updatedDate }}</strong>
                        </span>
                    @endif
                </div>
            </section>

            <section class="card client-card" aria-labelledby="client-section-title">
                <div class="block-header">
                    <span class="block-eyebrow">Cliente prospecto</span>
                    <h2 id="client-section-title" class="block-title">Datos del negocio y contacto</h2>
                </div>

                <div class="client-grid">
                    <div class="client-field">
                        <span class="client-label">Negocio</span>
                        <span class="client-value">
                            @if (filled($client?->name))
                                {{ $client->name }}
                            @else
                                <span class="muted-dash">No registrado</span>
                            @endif
                        </span>
                    </div>

                    <div class="client-field">
                        <span class="client-label">Contacto</span>
                        <span class="client-value">
                            @if (filled($client?->contact_name))
                                {{ $client->contact_name }}
                            @else
                                <span class="muted-dash">No registrado</span>
                            @endif
                        </span>
                    </div>

                    <div class="client-field">
                        <span class="client-label">WhatsApp / Teléfono</span>
                        <span class="client-value">
                            @if (filled($client?->phone))
                                <a href="tel:{{ preg_replace('/[^\d+]/', '', $client->phone) }}">{{ $client->phone }}</a>
                            @else
                                <span class="muted-dash">No registrado</span>
                            @endif
                        </span>
                    </div>

                    <div class="client-field">
                        <span class="client-label">Correo electrónico</span>
                        <span class="client-value">
                            @if (filled($client?->email))
                                <a href="mailto:{{ $client->email }}">{{ $client->email }}</a>
                            @else
                                <span class="muted-dash">No registrado</span>
                            @endif
                        </span>
                    </div>

                    <div class="client-field">
                        <span class="client-label">Ciudad / País</span>
                        <span class="client-value">
                            @if (filled($location))
                                {{ $location }}
                            @else
                                <span class="muted-dash">No registrado</span>
                            @endif
                        </span>
                    </div>

                    <div class="client-field">
                        <span class="client-label">Rubro</span>
                        <span class="client-value">
                            @if (filled($client?->industry))
                                {{ $client->industry }}
                            @else
                                <span class="muted-dash">No registrado</span>
                            @endif
                        </span>
                    </div>
                </div>
            </section>

            @forelse ($sectionsList as $section)
                @php
                    $items = is_array($section['items'] ?? null) ? $section['items'] : [];
                @endphp
                <section class="card section-card">
                    <div class="block-header">
                        <h2 class="block-title">{{ $section['title'] ?? 'Sección sin título' }}</h2>
                        @if (filled($section['description'] ?? null))
                            <p class="block-description">{{ $section['description'] }}</p>
                        @endif
                    </div>

                    @if (count($items) > 0)
                        <div class="qa-grid">
                            @foreach ($items as $item)
                                @php
                                    $itemLabel = (string) ($item['label'] ?? '');
                                    $itemValue = (string) ($item['value'] ?? '');
                                    $isLongValue = mb_strlen($itemValue) > 90 || str_contains($itemValue, "\n");
                                @endphp
                                <div class="qa-item {{ $isLongValue ? 'qa-item--wide' : '' }}">
                                    <span class="qa-label">{{ $itemLabel }}</span>
                                    <div class="qa-value">
                                        @if (filled($itemValue))
                                            {{ $itemValue }}
                                        @else
                                            <span class="muted-dash">Sin respuesta</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="empty-section">Sin respuestas registradas en esta sección.</p>
                    @endif
                </section>
            @empty
                <section class="card">
                    <p class="empty-section">Esta encuesta aún no tiene secciones ni respuestas registradas.</p>
                </section>
            @endforelse

            @if (filled($survey->internal_notes))
                <section class="card notes-card" aria-labelledby="internal-notes-title">
                    <div class="block-header">
                        <span class="block-eyebrow">Uso interno</span>
                        <h2 id="internal-notes-title" class="block-title">Notas internas para presupuesto</h2>
                    </div>
                    <div class="notes-body">{{ $survey->internal_notes }}</div>
                </section>
            @endif

            <footer class="doc-footer">
                Documento generado desde el panel administrativo de ChatPedido · {{ now()->format('d/m/Y H:i') }}
            </footer>
        </article>
    </main>

    <script>
        (() => {
            const markdownSummary = @json($markdownSummary ?? '');
            const copyButton = document.getElementById('copy-summary-btn');
            const printButton = document.getElementById('print-summary-btn');

            if (printButton) {
                printButton.addEventListener('click', () => window.print());
            }

            if (!copyButton) return;

            const statusEl = copyButton.nextElementSibling;
            const labelEl = copyButton.querySelector('.copy-btn-label');
            const defaultLabel = labelEl ? labelEl.textContent : 'Copiar resumen para presupuesto';
            let resetTimer = null;
            let lastAnnouncement = '';

            function legacyCopy(text) {
                const previousFocus = document.activeElement;
                const field = Object.assign(document.createElement('textarea'), { value: text });
                field.setAttribute('readonly', '');
                field.style.cssText = 'position:fixed;inset-block-start:0;inset-inline-start:0;opacity:0;pointer-events:none;';
                document.body.append(field);
                field.select();
                field.setSelectionRange(0, text.length);
                try {
                    return document.execCommand('copy');
                } finally {
                    field.remove();
                    previousFocus?.focus?.({ preventScroll: true });
                }
            }

            function reportCopy(ok) {
                clearTimeout(resetTimer);
                copyButton.removeAttribute('data-copied');
                copyButton.removeAttribute('data-failed');

                const visualLabel = ok ? '¡Copiado!' : 'No se pudo copiar';
                let announcement = ok ? 'Resumen copiado al portapapeles' : 'No se pudo copiar el resumen';
                if (announcement === lastAnnouncement) {
                    announcement += '\u00A0';
                }
                lastAnnouncement = announcement;

                if (statusEl) statusEl.textContent = '';
                void copyButton.offsetWidth;

                copyButton.setAttribute(ok ? 'data-copied' : 'data-failed', '');
                if (labelEl) labelEl.textContent = visualLabel;

                if (statusEl) {
                    requestAnimationFrame(() => {
                        statusEl.textContent = announcement;
                    });
                }

                resetTimer = setTimeout(() => {
                    copyButton.removeAttribute('data-copied');
                    copyButton.removeAttribute('data-failed');
                    if (labelEl) labelEl.textContent = defaultLabel;
                    if (statusEl) statusEl.textContent = '';
                }, 2200);
            }

            copyButton.addEventListener('click', async () => {
                const text = String(markdownSummary || '').trim();
                if (!text) {
                    reportCopy(false);
                    return;
                }

                try {
                    if (navigator.clipboard && window.isSecureContext) {
                        await navigator.clipboard.writeText(text);
                    } else if (!legacyCopy(text)) {
                        throw new Error('Legacy copy failed');
                    }
                    reportCopy(true);
                } catch {
                    try {
                        if (legacyCopy(text)) {
                            reportCopy(true);
                        } else {
                            reportCopy(false);
                        }
                    } catch {
                        reportCopy(false);
                    }
                }
            });
        })();
    </script>
</body>
</html>
