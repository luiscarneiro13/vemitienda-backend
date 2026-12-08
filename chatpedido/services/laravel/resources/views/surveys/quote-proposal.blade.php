@php
    $statusRaw = $quote->status instanceof \BackedEnum
        ? $quote->status->value
        : (string) ($quote->status ?? 'draft');
    $statusKey = strtolower(trim($statusRaw));

    $statusMap = [
        'draft' => ['label' => 'Borrador', 'class' => 'badge-status-draft'],
        'sent' => ['label' => 'Enviada', 'class' => 'badge-status-sent'],
        'in_review' => ['label' => 'En revisión', 'class' => 'badge-status-sent'],
        'approved' => ['label' => 'Aprobada', 'class' => 'badge-status-approved'],
        'accepted' => ['label' => 'Aprobada', 'class' => 'badge-status-approved'],
        'rejected' => ['label' => 'Rechazada', 'class' => 'badge-status-rejected'],
        'expired' => ['label' => 'Vencida', 'class' => 'badge-status-expired'],
    ];
    $statusMeta = $statusMap[$statusKey] ?? [
        'label' => ucfirst(str_replace('_', ' ', $statusRaw ?: 'Borrador')),
        'class' => 'badge-status-draft',
    ];

    $commercialModelRaw = $quote->commercial_model instanceof \BackedEnum
        ? $quote->commercial_model->value
        : (string) ($quote->commercial_model ?? '');
    $commercialModelKey = strtolower(trim($commercialModelRaw));

    $commercialModelMap = [
        'fixed_price' => 'Precio fijo / Llave en mano',
        'fixed' => 'Precio fijo',
        'hourly' => 'Por horas / Tiempo y materiales',
        'time_and_materials' => 'Tiempo y materiales',
        'milestone' => 'Por hitos / Fases',
        'retainer' => 'Fee mensual / Retainer',
        'hybrid' => 'Modelo híbrido',
        'custom_development' => 'Desarrollo a medida',
        'saas' => 'Suscripción SaaS',
    ];
    $commercialModelLabel = $commercialModelKey !== ''
        ? ($commercialModelMap[$commercialModelKey] ?? ucfirst(str_replace('_', ' ', $commercialModelRaw)))
        : null;

    $formatDate = static function ($value): ?string {
        if ($value instanceof \DateTimeInterface) {
            return $value->format('d/m/Y');
        }
        if (is_string($value) && trim($value) !== '') {
            try {
                return \Illuminate\Support\Carbon::parse($value)->format('d/m/Y');
            } catch (\Throwable) {
                return trim($value);
            }
        }
        return null;
    };

    $formatMoney = static fn ($amount): string => '$' . number_format((float) $amount, 2, '.', ',');

    $formatNumber = static function ($value): string {
        $num = (float) $value;
        if (abs($num - round($num)) < 0.005) {
            return number_format($num, 0, '.', ',');
        }
        return rtrim(rtrim(number_format($num, 2, '.', ','), '0'), '.');
    };

    $issuedDate = $formatDate($quote->created_at) ?? now()->format('d/m/Y');
    $validUntilDate = $formatDate($quote->valid_until);

    $hourlyRate = (float) ($quote->hourly_rate ?? 0);
    $discountPct = (float) ($quote->discount_pct ?? 0);
    $monthlySupportFee = (float) ($quote->monthly_support_fee ?? 0);
    $totalHours = (float) ($quote->total_hours ?? 0);
    $totalWeeks = (float) ($quote->total_weeks ?? 0);
    $subtotal = (float) ($quote->subtotal ?? 0);
    $discountAmount = (float) ($quote->discount_amount ?? 0);
    $total = (float) ($quote->total ?? 0);

    $client = $quote->prospectClient;
    $survey = $quote->survey;
    $location = collect([$client?->city, $client?->country])
        ->filter(fn ($v) => filled($v))
        ->implode(', ');

    $warnings = collect(is_iterable($quote->warnings ?? null) ? $quote->warnings : [])
        ->map(fn ($w) => is_string($w) ? trim($w) : '')
        ->filter(fn ($w) => $w !== '')
        ->values()
        ->all();

    $externalCosts = collect(is_iterable($quote->external_costs ?? null) ? $quote->external_costs : [])
        ->map(fn ($c) => is_string($c) ? trim($c) : '')
        ->filter(fn ($c) => $c !== '')
        ->values()
        ->all();

    $rawPhases = is_iterable($quote->phases ?? null) ? $quote->phases : [];
    $includedPhases = [];

    foreach ($rawPhases as $phase) {
        if (! is_array($phase)) {
            continue;
        }
        $phaseIncluded = array_key_exists('included', $phase) ? (bool) $phase['included'] : true;
        if (! $phaseIncluded) {
            continue;
        }

        $rawItems = is_array($phase['items'] ?? null) ? $phase['items'] : [];
        $items = [];
        $phaseHours = 0.0;
        $phaseAmount = 0.0;

        foreach ($rawItems as $item) {
            if (! is_array($item)) {
                continue;
            }
            $itemIncluded = array_key_exists('included', $item) ? (bool) $item['included'] : true;
            if (! $itemIncluded) {
                continue;
            }

            $hours = (float) ($item['hours'] ?? 0);
            $amount = $hours * $hourlyRate;
            $phaseHours += $hours;
            $phaseAmount += $amount;

            $items[] = [
                'module' => trim((string) ($item['module'] ?? 'Módulo sin nombre')),
                'description' => trim((string) ($item['description'] ?? '')),
                'hours' => $hours,
                'amount' => $amount,
            ];
        }

        if (count($items) === 0) {
            continue;
        }

        $includedPhases[] = [
            'name' => trim((string) ($phase['name'] ?? 'Fase sin título')),
            'duration_weeks' => (float) ($phase['duration_weeks'] ?? $phase['weeks'] ?? 0),
            'items' => $items,
            'subtotal_hours' => $phaseHours,
            'subtotal_amount' => $phaseAmount,
        ];
    }

    $weeksLabel = abs($totalWeeks - 1.0) < 0.005 ? 'semana' : 'semanas';
    $quoteTitle = filled($quote->title) ? $quote->title : 'Propuesta Técnica y Económica';
    $quoteNumber = filled($quote->quote_number) ? $quote->quote_number : 'COT-S/N';
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $quoteNumber }} · {{ $quoteTitle }} — ChatPedido</title>
    <style>
        :root {
            --ink: #1a162b;
            --ink-soft: #3a3352;
            --muted: #655e78;
            --purple: #6135bc;
            --purple-hover: #4c269c;
            --lilac: #ede7fb;
            --lilac-soft: #f6f3fd;
            --paper: #faf9fc;
            --surface: #ffffff;
            --line: #e4dfee;
            --line-strong: #d2cae2;
            --emerald: #10b981;
            --emerald-dark: #067647;
            --emerald-soft: #ecfdf5;
            --emerald-border: #a7f3d0;
            --shadow: 0 1px 2px rgba(26, 22, 43, 0.05), 0 10px 28px rgba(26, 22, 43, 0.04);

            --status-draft-bg: #f1eff6;
            --status-draft-fg: #514a63;
            --status-sent-bg: #ede7fb;
            --status-sent-fg: #4c269c;
            --status-approved-bg: #ecfdf5;
            --status-approved-fg: #067647;
            --status-rejected-bg: #fef2f2;
            --status-rejected-fg: #b42318;
            --status-expired-bg: #fff7ed;
            --status-expired-fg: #b45309;

            --warn-bg: #fffbeb;
            --warn-border: #fcd34d;
            --warn-ink: #78350f;
            --warn-muted: #92400e;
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
            padding-bottom: 56px;
        }

        .num {
            font-variant-numeric: tabular-nums;
        }

        /* Barra superior fija */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 40;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--line);
        }

        .topbar-inner {
            max-width: 980px;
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

        .btn-whatsapp {
            background: var(--emerald-soft);
            border-color: var(--emerald-border);
            color: var(--emerald-dark);
        }

        .btn-whatsapp:hover {
            background: #d1fae5;
            border-color: var(--emerald);
        }

        .btn-whatsapp[data-copied] {
            background: var(--emerald);
            border-color: var(--emerald);
            color: #ffffff;
        }

        .btn-whatsapp[data-failed] {
            background: var(--status-rejected-bg);
            border-color: #fecaca;
            color: var(--status-rejected-fg);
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
            opacity: 0;
            pointer-events: none;
            transform: translateY(-2px);
            transition: opacity 0.15s ease, transform 0.15s ease;
        }

        .copy-status:not(:empty) {
            opacity: 1;
            transform: translateY(0);
        }

        /* Contenedor del documento */
        .page {
            max-width: 980px;
            margin: 24px auto 0;
            padding: 0 20px;
        }

        .document {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Alertas internas (.no-print) */
        .warnings-banner {
            background: var(--warn-bg);
            border: 1px solid var(--warn-border);
            border-left: 4px solid #f59e0b;
            border-radius: 12px;
            padding: 14px 18px;
            color: var(--warn-ink);
        }

        .warnings-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 8px;
        }

        .warnings-title {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--warn-ink);
        }

        .warnings-title svg {
            width: 17px;
            height: 17px;
            color: #d97706;
            flex-shrink: 0;
        }

        .warnings-tag {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--warn-muted);
            background: rgba(245, 158, 11, 0.14);
            padding: 2px 8px;
            border-radius: 999px;
        }

        .warnings-list {
            list-style: disc;
            padding-left: 20px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            font-size: 0.875rem;
            color: var(--warn-ink);
        }

        /* Tarjetas */
        .card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 24px 28px;
            box-shadow: var(--shadow);
        }

        /* 1. Cabecera formal */
        .doc-header {
            position: relative;
            overflow: hidden;
            border-top: 4px solid var(--purple);
        }

        .doc-header-top {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--line);
            margin-bottom: 18px;
        }

        .brand-lockup {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-mark {
            width: 44px;
            height: 44px;
            border-radius: 11px;
            background: linear-gradient(135deg, var(--purple) 0%, var(--purple-hover) 100%);
            color: #ffffff;
            display: grid;
            place-items: center;
            font-weight: 800;
            font-size: 1rem;
            letter-spacing: -0.02em;
            flex-shrink: 0;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .brand-name {
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: -0.01em;
        }

        .brand-sub {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--purple);
            letter-spacing: 0.01em;
        }

        .doc-ref {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 6px;
            text-align: right;
        }

        .doc-number {
            font-size: 0.95rem;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: 0.02em;
            background: var(--lilac-soft);
            border: 1px solid #ddd2f6;
            padding: 4px 12px;
            border-radius: 8px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 700;
            line-height: 1.2;
        }

        .badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .badge-status-draft { background: var(--status-draft-bg); color: var(--status-draft-fg); }
        .badge-status-sent { background: var(--status-sent-bg); color: var(--status-sent-fg); }
        .badge-status-approved { background: var(--status-approved-bg); color: var(--status-approved-fg); }
        .badge-status-rejected { background: var(--status-rejected-bg); color: var(--status-rejected-fg); }
        .badge-status-expired { background: var(--status-expired-bg); color: var(--status-expired-fg); }

        .doc-eyebrow {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--purple);
            margin-bottom: 6px;
        }

        .doc-title {
            font-size: 1.55rem;
            font-weight: 800;
            color: var(--ink);
            line-height: 1.25;
            letter-spacing: -0.02em;
            margin-bottom: 14px;
        }

        .doc-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 20px;
            font-size: 0.85rem;
            color: var(--muted);
        }

        .doc-meta-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .doc-meta-item strong {
            color: var(--ink);
            font-weight: 600;
        }

        /* Encabezados de sección */
        .block-header {
            display: flex;
            flex-direction: column;
            gap: 3px;
            margin-bottom: 16px;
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
            font-size: 1.12rem;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: -0.01em;
        }

        /* 2. Datos del cliente y proyecto */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .info-field {
            background: var(--paper);
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 10px 13px;
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .info-field--wide {
            grid-column: span 2;
        }

        .info-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--muted);
        }

        .info-value {
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--ink);
            word-break: break-word;
        }

        .info-value a {
            color: var(--purple);
            text-decoration: none;
        }

        .info-value a:hover {
            text-decoration: underline;
        }

        .muted-dash {
            color: var(--muted);
            font-weight: 400;
            font-style: italic;
        }

        /* 3. Resumen Ejecutivo (3 KPI cards) */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .kpi-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 20px 22px;
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .kpi-card--highlight {
            background: linear-gradient(135deg, var(--purple) 0%, var(--purple-hover) 100%);
            border-color: var(--purple-hover);
            color: #ffffff;
        }

        .kpi-label {
            font-size: 0.76rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--muted);
        }

        .kpi-card--highlight .kpi-label {
            color: rgba(255, 255, 255, 0.82);
        }

        .kpi-value {
            font-size: 1.7rem;
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.02em;
            color: var(--ink);
        }

        .kpi-card--highlight .kpi-value {
            color: #ffffff;
        }

        .kpi-sub {
            font-size: 0.82rem;
            color: var(--muted);
        }

        .kpi-card--highlight .kpi-sub {
            color: rgba(255, 255, 255, 0.86);
        }

        .kpi-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-top: 2px;
            font-size: 0.75rem;
            font-weight: 700;
            color: #a7f3d0;
        }

        /* 4. Alcance Técnico por Fases */
        .phases-stack {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .phase-block {
            border: 1px solid var(--line);
            border-radius: 12px;
            overflow: hidden;
            background: var(--surface);
        }

        .phase-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 13px 18px;
            background: var(--lilac-soft);
            border-bottom: 1px solid var(--line);
        }

        .phase-title-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .phase-index {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 3px 9px;
            border-radius: 6px;
            background: var(--purple);
            color: #ffffff;
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .phase-name {
            font-size: 1rem;
            font-weight: 800;
            color: var(--ink);
        }

        .phase-duration {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--purple-hover);
            background: #ffffff;
            border: 1px solid #d9cdf5;
            padding: 3px 10px;
            border-radius: 999px;
        }

        .table-wrapper {
            overflow-x: auto;
            max-inline-size: 100%;
            container-type: inline-size;
        }

        .table-wrapper:focus-visible {
            outline: 2px solid var(--purple);
            outline-offset: -2px;
        }

        .scope-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        .scope-table thead th {
            background: #faf9fc;
            color: var(--muted);
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            text-align: left;
            padding: 10px 14px;
            border-bottom: 1px solid var(--line);
        }

        .scope-table thead th.col-num {
            width: 44px;
            text-align: center;
        }

        .scope-table thead th.col-hours {
            width: 92px;
            text-align: right;
        }

        .scope-table thead th.col-amount {
            width: 132px;
            text-align: right;
        }

        .scope-table tbody td {
            padding: 12px 14px;
            border-bottom: 1px solid var(--line);
            vertical-align: top;
        }

        .scope-table tbody tr:last-child td {
            border-bottom: 1px solid var(--line-strong);
        }

        .cell-num {
            text-align: center;
            font-weight: 700;
            color: var(--muted);
            font-size: 0.82rem;
        }

        .item-module {
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 3px;
        }

        .item-desc {
            font-size: 0.84rem;
            color: var(--ink-soft);
            line-height: 1.48;
            white-space: pre-line;
        }

        .cell-hours,
        .cell-amount {
            text-align: right;
            white-space: nowrap;
            font-weight: 600;
            color: var(--ink);
        }

        .scope-table tfoot td {
            padding: 11px 14px;
            background: var(--paper);
            font-weight: 700;
            color: var(--ink);
            font-size: 0.88rem;
        }

        .subtotal-label {
            text-align: right;
            color: var(--muted);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
        }

        .subtotal-amount {
            text-align: right;
            color: var(--purple-hover);
            font-weight: 800;
            white-space: nowrap;
        }

        .empty-state {
            padding: 18px;
            text-align: center;
            color: var(--muted);
            font-size: 0.9rem;
            background: var(--paper);
            border: 1px dashed var(--line-strong);
            border-radius: 10px;
        }

        /* 5. Resumen Financiero */
        .finance-card {
            display: grid;
            grid-template-columns: minmax(0, 1.1fr) minmax(280px, 0.9fr);
            gap: 24px;
            align-items: start;
        }

        .finance-context {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .finance-note {
            font-size: 0.88rem;
            color: var(--ink-soft);
            line-height: 1.55;
        }

        .support-box {
            margin-top: 6px;
            background: var(--emerald-soft);
            border: 1px solid var(--emerald-border);
            border-radius: 11px;
            padding: 13px 15px;
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .support-label {
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--emerald-dark);
        }

        .support-price {
            font-size: 1.08rem;
            font-weight: 800;
            color: var(--ink);
        }

        .support-desc {
            font-size: 0.8rem;
            color: var(--ink-soft);
        }

        .finance-totals {
            background: var(--paper);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 18px 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .finance-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 12px;
            font-size: 0.92rem;
            color: var(--ink-soft);
        }

        .finance-row strong {
            color: var(--ink);
            font-weight: 700;
        }

        .finance-row--discount {
            color: var(--emerald-dark);
        }

        .finance-row--discount strong {
            color: var(--emerald-dark);
        }

        .finance-divider {
            height: 1px;
            background: var(--line-strong);
            margin: 4px 0;
        }

        .finance-row--total {
            align-items: center;
            padding-top: 4px;
        }

        .finance-total-label {
            font-size: 0.88rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--ink);
        }

        .finance-total-value {
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--purple);
            letter-spacing: -0.02em;
        }

        /* 6. Condiciones, Exclusiones y Notas */
        .terms-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .terms-grid--single {
            grid-template-columns: 1fr;
        }

        .prose-text {
            font-size: 0.9rem;
            color: var(--ink-soft);
            line-height: 1.6;
            white-space: pre-line;
        }

        .clean-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .clean-list li {
            position: relative;
            padding-left: 18px;
            font-size: 0.9rem;
            color: var(--ink-soft);
            line-height: 1.5;
        }

        .clean-list li::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0.55em;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--purple);
        }

        /* Bloque sobrio de aprobación y firma */
        .approval-card {
            background: var(--surface);
        }

        .approval-intro {
            font-size: 0.88rem;
            color: var(--ink-soft);
            margin-bottom: 24px;
        }

        .signature-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 32px;
        }

        .signature-box {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .signature-role {
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--purple);
        }

        .signature-entity {
            font-size: 0.94rem;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 28px;
        }

        .signature-line {
            border-bottom: 1px solid var(--line-strong);
            margin-bottom: 6px;
        }

        .signature-caption {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            font-size: 0.78rem;
            color: var(--muted);
        }

        /* Pie de documento */
        .doc-footer {
            text-align: center;
            font-size: 0.8rem;
            color: var(--muted);
            padding-top: 4px;
        }

        /* Responsividad en pantalla */
        @media screen {
            @container (width < 580px) {
                .scope-table,
                .scope-table thead,
                .scope-table tbody,
                .scope-table tfoot,
                .scope-table tr,
                .scope-table th,
                .scope-table td {
                    display: block;
                }

                .scope-table thead {
                    display: none;
                }

                .scope-table tbody tr {
                    padding: 12px 14px;
                    border-bottom: 1px solid var(--line);
                }

                .scope-table tbody td {
                    border: none;
                    padding: 3px 0;
                    text-align: left;
                }

                .scope-table tbody td.cell-num {
                    font-size: 0.74rem;
                    color: var(--purple);
                }

                .scope-table tbody td.cell-num::before {
                    content: "Ítem #";
                }

                .scope-table tbody td.cell-hours::before {
                    content: "Esfuerzo: ";
                    color: var(--muted);
                    font-weight: 600;
                }

                .scope-table tbody td.cell-amount::before {
                    content: "Monto: ";
                    color: var(--muted);
                    font-weight: 600;
                }

                .scope-table tfoot tr {
                    display: flex;
                    flex-wrap: wrap;
                    justify-content: space-between;
                    align-items: center;
                    gap: 8px;
                    padding: 12px 14px;
                    background: var(--paper);
                }

                .scope-table tfoot td {
                    padding: 0;
                    background: transparent;
                }

                .scope-table tfoot td.subtotal-label {
                    width: 100%;
                    text-align: left;
                }
            }
        }

        @media (max-width: 780px) {
            .card {
                padding: 18px 18px;
            }

            .info-grid,
            .kpi-grid,
            .finance-card,
            .terms-grid,
            .signature-grid {
                grid-template-columns: 1fr;
            }

            .info-field--wide {
                grid-column: auto;
            }

            .doc-ref {
                align-items: flex-start;
                text-align: left;
            }
        }

        @media (max-width: 600px) {
            .topbar-inner {
                padding: 10px 14px;
            }

            .topbar-actions,
            .copy-wrap,
            .copy-wrap .btn,
            .topbar-actions .btn {
                width: 100%;
            }

            .page {
                padding: 0 12px;
                margin-top: 16px;
            }

            .doc-title {
                font-size: 1.3rem;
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
                color: #1a162b;
                font-size: 10pt;
                line-height: 1.42;
                padding: 0;
                min-height: auto;
            }

            .topbar,
            .no-print,
            .warnings-banner {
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
            .kpi-grid,
            .finance-card,
            .terms-card,
            .notes-card,
            .approval-card {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .block-header,
            .phase-header {
                break-after: avoid;
                page-break-after: avoid;
            }

            .info-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 7pt 9pt;
            }

            .info-field {
                padding: 6pt 8pt;
                break-inside: avoid;
            }

            .info-value a {
                color: inherit;
                text-decoration: none;
            }

            .kpi-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 10pt;
            }

            .kpi-card {
                box-shadow: none;
                padding: 11pt 13pt;
                border-radius: 8px;
            }

            .kpi-value {
                font-size: 14pt;
            }

            .phase-block {
                border-radius: 8px;
                break-inside: auto;
            }

            .table-wrapper {
                overflow: visible;
                container-type: normal;
            }

            .scope-table thead {
                display: table-header-group;
            }

            .scope-table tfoot {
                display: table-row-group;
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .scope-table tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .scope-table tbody td {
                padding: 8pt 10pt;
            }

            .scope-table tfoot td {
                padding: 8pt 10pt;
            }

            .finance-card {
                grid-template-columns: minmax(0, 1.05fr) minmax(220pt, 0.95fr);
                gap: 14pt;
            }

            .terms-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12pt;
            }

            .terms-grid--single {
                grid-template-columns: 1fr;
            }

            .signature-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 24pt;
            }

            .signature-entity {
                margin-bottom: 22pt;
            }

            .doc-footer {
                margin-top: 4pt;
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
                <span>Volver a la cotización</span>
            </a>

            <div class="topbar-actions">
                <span class="copy-wrap">
                    <button type="button" id="copy-whatsapp-btn" class="btn btn-whatsapp copy-btn">
                        <svg class="icon-copy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                        </svg>
                        <svg class="icon-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span class="copy-btn-label">Copiar propuesta para WhatsApp</span>
                    </button>
                    <span class="copy-status" role="status" aria-live="polite"></span>
                </span>

                <button type="button" id="print-proposal-btn" class="btn btn-primary">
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
            @if (! empty($warnings))
                <aside class="warnings-banner no-print" role="note" aria-labelledby="warnings-heading">
                    <div class="warnings-header">
                        <h2 id="warnings-heading" class="warnings-title">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                                <line x1="12" y1="9" x2="12" y2="13"></line>
                                <line x1="12" y1="17" x2="12.01" y2="17"></line>
                            </svg>
                            <span>Observaciones internas de revisión</span>
                        </h2>
                        <span class="warnings-tag">Solo visible en pantalla · No se imprime</span>
                    </div>
                    <ul class="warnings-list">
                        @foreach ($warnings as $warning)
                            <li>{{ $warning }}</li>
                        @endforeach
                    </ul>
                </aside>
            @endif

            {{-- 1. Cabecera formal --}}
            <section class="card doc-header" aria-labelledby="proposal-title">
                <div class="doc-header-top">
                    <div class="brand-lockup">
                        <div class="brand-mark" aria-hidden="true">CP</div>
                        <div class="brand-text">
                            <span class="brand-name">ChatPedido</span>
                            <span class="brand-sub">Informe Técnico de Alcance y Propuesta Económica</span>
                        </div>
                    </div>

                    <div class="doc-ref">
                        <span class="doc-number num">{{ $quoteNumber }}</span>
                        <span class="badge {{ $statusMeta['class'] }}">
                            <span class="badge-dot" aria-hidden="true"></span>
                            {{ $statusMeta['label'] }}
                        </span>
                    </div>
                </div>

                <span class="doc-eyebrow">Propuesta Formal de Desarrollo</span>
                <h1 id="proposal-title" class="doc-title">{{ $quoteTitle }}</h1>

                <div class="doc-meta">
                    <span class="doc-meta-item">
                        <span>Fecha de emisión:</span>
                        <strong class="num">{{ $issuedDate }}</strong>
                    </span>

                    @if ($validUntilDate)
                        <span class="doc-meta-item">
                            <span>Válida hasta:</span>
                            <strong class="num">{{ $validUntilDate }}</strong>
                        </span>
                    @endif

                    @if ($commercialModelLabel)
                        <span class="doc-meta-item">
                            <span>Modalidad comercial:</span>
                            <strong>{{ $commercialModelLabel }}</strong>
                        </span>
                    @endif
                </div>
            </section>

            {{-- 2. Datos del Cliente y Proyecto --}}
            <section class="card client-card" aria-labelledby="client-heading">
                <div class="block-header">
                    <span class="block-eyebrow">Datos generales</span>
                    <h2 id="client-heading" class="block-title">Información del cliente y proyecto</h2>
                </div>

                <div class="info-grid">
                    <div class="info-field">
                        <span class="info-label">Cliente / Empresa</span>
                        <span class="info-value">
                            @if (filled($client?->name))
                                {{ $client->name }}
                            @else
                                <span class="muted-dash">No registrado</span>
                            @endif
                        </span>
                    </div>

                    <div class="info-field">
                        <span class="info-label">Contacto principal</span>
                        <span class="info-value">
                            @if (filled($client?->contact_name))
                                {{ $client->contact_name }}
                            @else
                                <span class="muted-dash">No registrado</span>
                            @endif
                        </span>
                    </div>

                    <div class="info-field">
                        <span class="info-label">WhatsApp / Teléfono</span>
                        <span class="info-value num">
                            @if (filled($client?->phone))
                                <a href="tel:{{ preg_replace('/[^\d+]/', '', $client->phone) }}">{{ $client->phone }}</a>
                            @else
                                <span class="muted-dash">No registrado</span>
                            @endif
                        </span>
                    </div>

                    <div class="info-field">
                        <span class="info-label">Correo electrónico</span>
                        <span class="info-value">
                            @if (filled($client?->email))
                                <a href="mailto:{{ $client->email }}">{{ $client->email }}</a>
                            @else
                                <span class="muted-dash">No registrado</span>
                            @endif
                        </span>
                    </div>

                    <div class="info-field">
                        <span class="info-label">Ubicación</span>
                        <span class="info-value">
                            @if (filled($location))
                                {{ $location }}
                            @else
                                <span class="muted-dash">No registrada</span>
                            @endif
                        </span>
                    </div>

                    <div class="info-field">
                        <span class="info-label">Rubro / Industria</span>
                        <span class="info-value">
                            @if (filled($client?->industry))
                                {{ $client->industry }}
                            @else
                                <span class="muted-dash">No registrado</span>
                            @endif
                        </span>
                    </div>

                    @if (filled($survey?->title))
                        <div class="info-field info-field--wide">
                            <span class="info-label">Levantamiento de referencia</span>
                            <span class="info-value">{{ $survey->title }}</span>
                        </div>
                    @endif

                    @if ($commercialModelLabel)
                        <div class="info-field">
                            <span class="info-label">Modelo comercial</span>
                            <span class="info-value">{{ $commercialModelLabel }}</span>
                        </div>
                    @endif
                </div>
            </section>

            {{-- 3. Resumen Ejecutivo (3 KPI cards) --}}
            <section class="kpi-grid" aria-label="Resumen ejecutivo de la propuesta">
                <div class="kpi-card kpi-card--highlight">
                    <span class="kpi-label">Inversión Total</span>
                    <span class="kpi-value num">{{ $formatMoney($total) }} USD</span>
                    @if ($discountPct > 0 || $discountAmount > 0)
                        <span class="kpi-badge num">
                            Incluye {{ $formatNumber($discountPct) }}% de descuento ({{ $formatMoney($discountAmount) }} USD)
                        </span>
                    @else
                        <span class="kpi-sub">Desarrollo integral según alcance detallado</span>
                    @endif
                </div>

                <div class="kpi-card">
                    <span class="kpi-label">Duración Total</span>
                    <span class="kpi-value num">{{ $formatNumber($totalWeeks) }} {{ $weeksLabel }}</span>
                    <span class="kpi-sub">
                        @if (count($includedPhases) > 0)
                            Distribuido en {{ count($includedPhases) }} {{ count($includedPhases) === 1 ? 'fase de entrega' : 'fases de entrega' }}
                        @else
                            Cronograma estimado de ejecución
                        @endif
                    </span>
                </div>

                <div class="kpi-card">
                    <span class="kpi-label">Esfuerzo Estimado</span>
                    <span class="kpi-value num">{{ $formatNumber($totalHours) }} h</span>
                    <span class="kpi-sub num">Tarifa técnica: {{ $formatMoney($hourlyRate) }} USD / hora</span>
                </div>
            </section>

            {{-- 4. Alcance Técnico Detallado por Fases --}}
            <section class="card" aria-labelledby="scope-heading">
                <div class="block-header">
                    <span class="block-eyebrow">Desglose de entregables</span>
                    <h2 id="scope-heading" class="block-title">Alcance Técnico Detallado por Fases</h2>
                </div>

                @if (count($includedPhases) > 0)
                    <div class="phases-stack">
                        @foreach ($includedPhases as $phaseIdx => $phase)
                            @php
                                $phaseNum = $phaseIdx + 1;
                                $phaseWeeks = $phase['duration_weeks'];
                                $phaseWeeksWord = abs($phaseWeeks - 1.0) < 0.005 ? 'semana' : 'semanas';
                                $phaseTableTitleId = 'phase-title-' . $phaseNum;
                            @endphp
                            <div class="phase-block">
                                <div class="phase-header">
                                    <div class="phase-title-group">
                                        <span class="phase-index">Fase {{ $phaseNum }}</span>
                                        <h3 id="{{ $phaseTableTitleId }}" class="phase-name">{{ $phase['name'] }}</h3>
                                    </div>
                                    @if ($phaseWeeks > 0)
                                        <span class="phase-duration num">
                                            {{ $formatNumber($phaseWeeks) }} {{ $phaseWeeksWord }}
                                        </span>
                                    @endif
                                </div>

                                <div class="table-wrapper" tabindex="0" role="region" aria-labelledby="{{ $phaseTableTitleId }}">
                                    <table class="scope-table">
                                        <thead>
                                            <tr>
                                                <th scope="col" class="col-num">#</th>
                                                <th scope="col">Funcionalidad y Alcance Técnico</th>
                                                <th scope="col" class="col-hours">Horas</th>
                                                <th scope="col" class="col-amount">Monto (USD)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($phase['items'] as $itemIdx => $item)
                                                <tr>
                                                    <td class="cell-num num">{{ $itemIdx + 1 }}</td>
                                                    <td>
                                                        <div class="item-module">{{ $item['module'] }}</div>
                                                        @if ($item['description'] !== '')
                                                            <div class="item-desc">{{ $item['description'] }}</div>
                                                        @endif
                                                    </td>
                                                    <td class="cell-hours num">{{ $formatNumber($item['hours']) }} h</td>
                                                    <td class="cell-amount num">{{ $formatMoney($item['amount']) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="2" class="subtotal-label">
                                                    Subtotal Fase {{ $phaseNum }}
                                                </td>
                                                <td class="cell-hours num">{{ $formatNumber($phase['subtotal_hours']) }} h</td>
                                                <td class="subtotal-amount num">{{ $formatMoney($phase['subtotal_amount']) }}</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="empty-state">No hay fases ni ítems incluidos registrados en esta cotización.</p>
                @endif
            </section>

            {{-- 5. Resumen Financiero --}}
            <section class="card finance-card" aria-labelledby="finance-heading">
                <div class="finance-context">
                    <div class="block-header" style="margin-bottom: 6px;">
                        <span class="block-eyebrow">Inversión</span>
                        <h2 id="finance-heading" class="block-title">Resumen Financiero</h2>
                    </div>

                    <p class="finance-note">
                        Todos los montos están expresados en dólares estadounidenses (USD) y corresponden exclusivamente a las fases y funcionalidades detalladas en el alcance técnico.
                    </p>

                    @if ($monthlySupportFee > 0)
                        <div class="support-box">
                            <span class="support-label">Soporte, Mantenimiento y Hosting Mensual (Opcional)</span>
                            <span class="support-price num">{{ $formatMoney($monthlySupportFee) }} USD / mes</span>
                            <span class="support-desc">
                                Incluye monitoreo preventivo, respaldos, actualizaciones de seguridad y soporte técnico continuo tras la puesta en producción.
                            </span>
                        </div>
                    @endif
                </div>

                <div class="finance-totals" aria-label="Desglose económico total">
                    <div class="finance-row">
                        <span>Esfuerzo total estimado</span>
                        <strong class="num">{{ $formatNumber($totalHours) }} h × {{ $formatMoney($hourlyRate) }}/h</strong>
                    </div>

                    <div class="finance-row">
                        <span>Subtotal</span>
                        <strong class="num">{{ $formatMoney($subtotal) }} USD</strong>
                    </div>

                    @if ($discountPct > 0 || $discountAmount > 0)
                        <div class="finance-row finance-row--discount">
                            <span>
                                Descuento comercial
                                @if ($discountPct > 0)
                                    ({{ $formatNumber($discountPct) }}%)
                                @endif
                            </span>
                            <strong class="num">-{{ $formatMoney($discountAmount) }} USD</strong>
                        </div>
                    @endif

                    <div class="finance-divider" role="separator"></div>

                    <div class="finance-row finance-row--total">
                        <span class="finance-total-label">Total Inversión</span>
                        <span class="finance-total-value num">{{ $formatMoney($total) }} USD</span>
                    </div>
                </div>
            </section>

            {{-- 6. Condiciones de pago y Exclusiones --}}
            @if (filled($quote->payment_terms) || ! empty($externalCosts))
                <div class="terms-grid {{ (filled($quote->payment_terms) xor ! empty($externalCosts)) ? 'terms-grid--single' : '' }}">
                    @if (filled($quote->payment_terms))
                        <section class="card terms-card" aria-labelledby="payment-heading">
                            <div class="block-header">
                                <span class="block-eyebrow">Condiciones comerciales</span>
                                <h2 id="payment-heading" class="block-title">Condiciones de Pago</h2>
                            </div>
                            <div class="prose-text">{{ $quote->payment_terms }}</div>
                        </section>
                    @endif

                    @if (! empty($externalCosts))
                        <section class="card terms-card" aria-labelledby="exclusions-heading">
                            <div class="block-header">
                                <span class="block-eyebrow">Límites del alcance</span>
                                <h2 id="exclusions-heading" class="block-title">Exclusiones y Costos de Terceros</h2>
                            </div>
                            <ul class="clean-list">
                                @foreach ($externalCosts as $cost)
                                    <li>{{ $cost }}</li>
                                @endforeach
                            </ul>
                        </section>
                    @endif
                </div>
            @endif

            {{-- Notas adicionales --}}
            @if (filled($quote->notes))
                <section class="card notes-card" aria-labelledby="notes-heading">
                    <div class="block-header">
                        <span class="block-eyebrow">Consideraciones</span>
                        <h2 id="notes-heading" class="block-title">Notas Adicionales</h2>
                    </div>
                    <div class="prose-text">{{ $quote->notes }}</div>
                </section>
            @endif

            {{-- Bloque sobrio de aprobación y firma --}}
            <section class="card approval-card" aria-labelledby="approval-heading">
                <div class="block-header">
                    <span class="block-eyebrow">Conformidad</span>
                    <h2 id="approval-heading" class="block-title">Aprobación de la Propuesta</h2>
                </div>

                <p class="approval-intro">
                    La firma de este documento confirma la aceptación del alcance técnico, cronograma estimado y condiciones económicas descritas en la propuesta <strong class="num">{{ $quoteNumber }}</strong>.
                </p>

                <div class="signature-grid">
                    <div class="signature-box">
                        <span class="signature-role">Aceptado por el Cliente</span>
                        <span class="signature-entity">{{ filled($client?->name) ? $client->name : 'Representante del Cliente' }}</span>
                        <div class="signature-line" aria-hidden="true"></div>
                        <div class="signature-caption">
                            <span>Nombre, cargo y firma</span>
                            <span>Fecha: ____ / ____ / ________</span>
                        </div>
                    </div>

                    <div class="signature-box">
                        <span class="signature-role">Emitido por el Proveedor</span>
                        <span class="signature-entity">ChatPedido</span>
                        <div class="signature-line" aria-hidden="true"></div>
                        <div class="signature-caption">
                            <span>Representante técnico / comercial</span>
                            <span>Fecha: {{ $issuedDate }}</span>
                        </div>
                    </div>
                </div>
            </section>

            <footer class="doc-footer">
                ChatPedido · Propuesta {{ $quoteNumber }} · Documento generado el {{ now()->format('d/m/Y H:i') }}
            </footer>
        </article>
    </main>

    <script>
        (() => {
            const whatsappText = @json($whatsappText ?? '');
            const copyButton = document.getElementById('copy-whatsapp-btn');
            const printButton = document.getElementById('print-proposal-btn');

            if (printButton) {
                printButton.addEventListener('click', () => window.print());
            }

            if (!copyButton) return;

            const statusEl = copyButton.nextElementSibling;
            const labelEl = copyButton.querySelector('.copy-btn-label');
            const defaultLabel = labelEl ? labelEl.textContent : 'Copiar propuesta para WhatsApp';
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
                let announcement = ok ? 'Propuesta copiada para WhatsApp' : 'No se pudo copiar la propuesta';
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
                const text = String(whatsappText || '').trim();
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
