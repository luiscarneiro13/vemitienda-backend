@php
    use App\Filament\Resources\PaymentMethods\PaymentMethodResource;

    $searchTerm = trim((string) ($search ?? ''));
    $typeFilterValue = (string) ($typeFilter ?? '');
    $statusFilterValue = (string) ($statusFilter ?? '');
    $hasActiveFilters = $searchTerm !== '' || $typeFilterValue !== '' || $statusFilterValue !== '';
    $items = $paymentMethods ?? $methods ?? collect();
@endphp

<x-filament-panels::page class="cp-payments-page">
    <style>
        .cp-payments-page {
            --cp-pay-bg: #ffffff;
            --cp-pay-details-bg: #f9fafb;
            --cp-pay-border: #e5e7eb;
            --cp-pay-border-hover: #d1d5db;
            --cp-pay-text: #111827;
            --cp-pay-muted: #6b7280;
            --cp-pay-pill-bg: #f3f4f6;
            --cp-pay-pill-text: #111827;
            --cp-pay-type-bg: rgba(124, 58, 237, 0.08);
            --cp-pay-type-text: #6d28d9;
            --cp-pay-accent: #7c3aed;
            --cp-pay-accent-hover-bg: #f3f4f6;
            --cp-pay-accent-ring: rgba(124, 58, 237, 0.16);
            --cp-pay-danger: #dc2626;
            --cp-pay-danger-hover-bg: rgba(220, 38, 38, 0.08);
            --cp-pay-toggle-off: #d1d5db;
            --cp-pay-toggle-on: #7c3aed;
            --cp-pay-toggle-thumb: #ffffff;
            --cp-pay-shadow: 0 1px 2px rgba(17, 24, 39, 0.05);
            --cp-pay-shadow-hover: 0 4px 12px rgba(17, 24, 39, 0.08);
        }

        .dark .cp-payments-page {
            --cp-pay-bg: #242034;
            --cp-pay-details-bg: #1d192b;
            --cp-pay-border: #2e293d;
            --cp-pay-border-hover: #3f3854;
            --cp-pay-text: #f9fafb;
            --cp-pay-muted: #9ca3af;
            --cp-pay-pill-bg: #2e293d;
            --cp-pay-pill-text: #f3f4f6;
            --cp-pay-type-bg: rgba(167, 139, 250, 0.14);
            --cp-pay-type-text: #c4b5fd;
            --cp-pay-accent: #a78bfa;
            --cp-pay-accent-hover-bg: rgba(167, 139, 250, 0.12);
            --cp-pay-accent-ring: rgba(167, 139, 250, 0.22);
            --cp-pay-danger: #f87171;
            --cp-pay-danger-hover-bg: rgba(248, 113, 113, 0.12);
            --cp-pay-toggle-off: #3f3854;
            --cp-pay-toggle-on: #7c3aed;
            --cp-pay-toggle-thumb: #ffffff;
            --cp-pay-shadow: 0 1px 2px rgba(0, 0, 0, 0.24);
            --cp-pay-shadow-hover: 0 6px 16px rgba(0, 0, 0, 0.34);
        }

        .cp-payments-wrapper {
            display: flex;
            flex-direction: column;
            gap: 16px;
            inline-size: 100%;
        }

        /* Barra de herramientas: grid de 12 columnas */
        .cp-payments-toolbar {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 12px;
            align-items: center;
            inline-size: 100%;
        }

        @media (min-width: 640px) {
            .cp-payments-toolbar {
                gap: 16px;
            }
        }

        .cp-payments-search {
            position: relative;
            grid-column: span 12 / span 12;
            inline-size: 100%;
        }

        @media (min-width: 1024px) {
            .cp-payments-search {
                grid-column: span 3 / span 3;
            }
        }

        .cp-payments-search__icon {
            position: absolute;
            inset-inline-start: 14px;
            inset-block-start: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            color: var(--cp-pay-muted);
            pointer-events: none;
            display: block;
        }

        .cp-payments-search__input {
            display: block;
            inline-size: 100%;
            min-block-size: 44px;
            padding-block: 10px;
            padding-inline-start: 42px;
            padding-inline-end: 40px;
            border-radius: 12px;
            border: 1px solid var(--cp-pay-border);
            background-color: var(--cp-pay-bg);
            color: var(--cp-pay-text);
            font-size: 14px;
            line-height: 1.4;
            box-shadow: var(--cp-pay-shadow);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .cp-payments-search__input::placeholder {
            color: var(--cp-pay-muted);
        }

        .cp-payments-search__input::-webkit-search-cancel-button {
            -webkit-appearance: none;
            appearance: none;
        }

        .cp-payments-search__input:focus {
            outline: none;
            border-color: var(--cp-pay-accent);
            box-shadow: 0 0 0 3px var(--cp-pay-accent-ring);
        }

        .cp-payments-search__clear {
            position: absolute;
            inset-inline-end: 8px;
            inset-block-start: 50%;
            transform: translateY(-50%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: var(--cp-pay-muted);
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .cp-payments-search__clear:hover {
            background-color: var(--cp-pay-accent-hover-bg);
            color: var(--cp-pay-text);
        }

        .cp-payments-search__clear:focus-visible {
            outline: 2px solid var(--cp-pay-accent);
            outline-offset: 1px;
        }

        .cp-payments-search__clear svg {
            display: block;
            width: 16px;
            height: 16px;
        }

        /* Selectores de filtro */
        .cp-payments-filter {
            position: relative;
            grid-column: span 12 / span 12;
            inline-size: 100%;
        }

        @media (min-width: 640px) {
            .cp-payments-filter {
                grid-column: span 6 / span 6;
            }
        }

        @media (min-width: 1024px) {
            .cp-payments-filter {
                grid-column: span 3 / span 3;
            }
        }

        .cp-payments-filter__select {
            display: block;
            inline-size: 100%;
            min-block-size: 44px;
            padding-block: 10px;
            padding-inline-start: 14px;
            padding-inline-end: 36px;
            border-radius: 12px;
            border: 1px solid var(--cp-pay-border);
            background-color: var(--cp-pay-bg);
            color: var(--cp-pay-text);
            font-size: 14px;
            line-height: 1.4;
            box-shadow: var(--cp-pay-shadow);
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .cp-payments-filter__select:focus {
            outline: none;
            border-color: var(--cp-pay-accent);
            box-shadow: 0 0 0 3px var(--cp-pay-accent-ring);
        }

        .cp-payments-filter__chevron {
            position: absolute;
            inset-inline-end: 12px;
            inset-block-start: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: var(--cp-pay-muted);
            pointer-events: none;
            display: block;
        }

        /* Botón discreto limpiar filtros */
        .cp-payments-toolbar__reset {
            grid-column: span 12 / span 12;
            display: flex;
            align-items: center;
        }

        @media (min-width: 1024px) {
            .cp-payments-toolbar__reset {
                grid-column: span 3 / span 3;
                justify-content: flex-start;
            }
        }

        .cp-payments-reset-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-block-size: 40px;
            padding: 8px 12px;
            border-radius: 10px;
            border: 1px solid var(--cp-pay-border);
            background-color: transparent;
            color: var(--cp-pay-muted);
            font-size: 13px;
            font-weight: 500;
            line-height: 1.3;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .cp-payments-reset-btn:hover {
            background-color: var(--cp-pay-accent-hover-bg);
            border-color: var(--cp-pay-border-hover);
            color: var(--cp-pay-text);
        }

        .cp-payments-reset-btn:focus-visible {
            outline: 2px solid var(--cp-pay-accent);
            outline-offset: 2px;
        }

        .cp-payments-reset-btn svg {
            display: block;
            width: 15px;
            height: 15px;
            flex-shrink: 0;
        }

        /* Grilla responsiva de cards */
        .cp-payments-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
            transition: opacity 0.15s ease;
        }

        .cp-payments-grid--loading {
            opacity: 0.6;
        }

        @media (min-width: 640px) {
            .cp-payments-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 16px;
            }
        }

        @media (min-width: 1280px) {
            .cp-payments-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 16px;
            }
        }

        @media (min-width: 1536px) {
            .cp-payments-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 16px;
            }
        }

        /* Card individual de método de pago */
        .cp-payment-card {
            background-color: var(--cp-pay-bg);
            border: 1px solid var(--cp-pay-border);
            border-radius: 12px;
            box-shadow: var(--cp-pay-shadow);
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            min-inline-size: 0;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .cp-payment-card:hover {
            border-color: var(--cp-pay-border-hover);
            box-shadow: var(--cp-pay-shadow-hover);
        }

        /* Cabecera */
        .cp-payment-card__header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            min-inline-size: 0;
        }

        .cp-payment-card__identity {
            display: flex;
            flex-direction: column;
            gap: 4px;
            min-inline-size: 0;
            flex: 1 1 auto;
        }

        .cp-payment-card__label {
            margin: 0;
            font-size: 11px;
            font-weight: 500;
            line-height: 1.3;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--cp-pay-muted);
        }

        .cp-payment-card__title {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.4;
            color: var(--cp-pay-text);
            overflow-wrap: anywhere;
        }

        .cp-payment-card__company {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            align-self: flex-start;
            margin-block-start: 2px;
            padding: 2px 8px;
            border-radius: 9999px;
            background-color: var(--cp-pay-pill-bg);
            color: var(--cp-pay-muted);
            font-size: 11px;
            font-weight: 500;
            line-height: 1.4;
            max-inline-size: 100%;
        }

        .cp-payment-card__company-name {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .cp-payment-card__company svg {
            display: block;
            width: 12px;
            height: 12px;
            flex-shrink: 0;
        }

        .cp-payment-card__type-badge {
            display: inline-flex;
            align-items: center;
            flex-shrink: 0;
            padding: 4px 10px;
            border-radius: 9999px;
            background-color: var(--cp-pay-type-bg);
            color: var(--cp-pay-type-text);
            font-size: 11px;
            font-weight: 600;
            line-height: 1.25;
            white-space: nowrap;
            max-inline-size: 160px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Resumen compacto de datos o instrucciones */
        .cp-payment-card__summary {
            display: flex;
            flex-direction: column;
            gap: 5px;
            padding: 10px 12px;
            border-radius: 10px;
            background-color: var(--cp-pay-details-bg);
            border: 1px solid var(--cp-pay-border);
            min-inline-size: 0;
        }

        .cp-payment-card__fields {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 4px;
            min-inline-size: 0;
        }

        .cp-payment-card__field {
            display: flex;
            align-items: baseline;
            gap: 6px;
            min-inline-size: 0;
            font-size: 12px;
            line-height: 1.45;
        }

        .cp-payment-card__field-label {
            color: var(--cp-pay-muted);
            font-weight: 500;
            flex-shrink: 0;
        }

        .cp-payment-card__field-value {
            color: var(--cp-pay-text);
            font-weight: 500;
            font-variant-numeric: tabular-nums;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            min-inline-size: 0;
        }

        .cp-payment-card__instructions {
            margin: 0;
            font-size: 12px;
            line-height: 1.5;
            color: var(--cp-pay-muted);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            overflow-wrap: anywhere;
        }

        /* Atributos en grilla de 3 columnas */
        .cp-payment-card__metrics {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin: 0;
            margin-block-start: auto;
            padding-block-start: 12px;
            border-top: 1px solid var(--cp-pay-border);
        }

        .cp-payment-card__metric {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 6px;
            min-inline-size: 0;
        }

        .cp-payment-card__value {
            margin: 0;
            min-block-size: 24px;
            display: inline-flex;
            align-items: center;
        }

        .cp-payment-card__pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 4px 10px;
            border-radius: 9999px;
            background-color: var(--cp-pay-pill-bg);
            color: var(--cp-pay-pill-text);
            font-size: 13px;
            font-weight: 600;
            line-height: 1.2;
            font-variant-numeric: tabular-nums;
        }

        /* Toggle switch interactivo morado */
        .cp-payment-card__switch {
            position: relative;
            display: inline-flex;
            align-items: center;
            width: 40px;
            height: 22px;
            padding: 2px;
            border: 0;
            border-radius: 9999px;
            background-color: var(--cp-pay-toggle-off);
            cursor: pointer;
            flex-shrink: 0;
            transition: background-color 0.18s ease, opacity 0.15s ease;
        }

        .cp-payment-card__switch.is-on {
            background-color: var(--cp-pay-toggle-on);
        }

        .cp-payment-card__switch:focus-visible {
            outline: 2px solid var(--cp-pay-accent);
            outline-offset: 2px;
        }

        .cp-payment-card__switch:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }

        .cp-payment-card__switch-thumb {
            display: block;
            width: 18px;
            height: 18px;
            border-radius: 9999px;
            background-color: var(--cp-pay-toggle-thumb);
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
            transform: translateX(0);
            transition: transform 0.18s ease;
        }

        .cp-payment-card__switch.is-on .cp-payment-card__switch-thumb {
            transform: translateX(18px);
        }

        /* Pie de acciones */
        .cp-payment-card__footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            padding-block-start: 12px;
            border-top: 1px solid var(--cp-pay-border);
        }

        .cp-payment-card__action {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 10px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.4;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .cp-payment-card__action svg {
            display: block;
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .cp-payment-card__action--edit {
            color: var(--cp-pay-accent);
        }

        .cp-payment-card__action--edit:hover {
            background-color: var(--cp-pay-accent-hover-bg);
        }

        .cp-payment-card__action--edit:focus-visible {
            outline: 2px solid var(--cp-pay-accent);
            outline-offset: 2px;
        }

        .cp-payment-card__action--delete {
            color: var(--cp-pay-danger);
        }

        .cp-payment-card__action--delete:hover {
            background-color: var(--cp-pay-danger-hover-bg);
        }

        .cp-payment-card__action--delete:focus-visible {
            outline: 2px solid var(--cp-pay-danger);
            outline-offset: 2px;
        }

        /* Estado vacío */
        .cp-payments-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 10px;
            padding: 44px 20px;
            border-radius: 12px;
            border: 1px dashed var(--cp-pay-border);
            background-color: var(--cp-pay-bg);
            box-shadow: var(--cp-pay-shadow);
        }

        .cp-payments-empty__icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            border-radius: 9999px;
            background-color: var(--cp-pay-pill-bg);
            color: var(--cp-pay-muted);
        }

        .cp-payments-empty__icon svg {
            display: block;
            width: 24px;
            height: 24px;
        }

        .cp-payments-empty__title {
            margin: 0;
            font-size: 15px;
            font-weight: 600;
            color: var(--cp-pay-text);
        }

        .cp-payments-empty__description {
            margin: 0;
            max-inline-size: 400px;
            font-size: 13px;
            line-height: 1.5;
            color: var(--cp-pay-muted);
        }

        .cp-payments-empty__action {
            margin-block-start: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 7px 14px;
            border-radius: 10px;
            border: 1px solid var(--cp-pay-border);
            background-color: transparent;
            color: var(--cp-pay-accent);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .cp-payments-empty__action:hover {
            background-color: var(--cp-pay-accent-hover-bg);
        }

        .cp-payments-empty__action:focus-visible {
            outline: 2px solid var(--cp-pay-accent);
            outline-offset: 2px;
        }

        @media (prefers-reduced-motion: reduce) {
            .cp-payments-search__input,
            .cp-payments-search__clear,
            .cp-payments-filter__select,
            .cp-payments-reset-btn,
            .cp-payments-grid,
            .cp-payment-card,
            .cp-payment-card__switch,
            .cp-payment-card__switch-thumb,
            .cp-payment-card__action,
            .cp-payments-empty__action {
                transition: none;
            }
        }
    </style>

    <div class="cp-payments-wrapper">
        <div class="cp-payments-toolbar">
            <div class="cp-payments-search">
                <svg class="cp-payments-search__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m20 20-3.5-3.5"></path>
                </svg>

                <input
                    type="search"
                    class="cp-payments-search__input"
                    placeholder="Buscar método de pago"
                    aria-label="Buscar métodos de pago"
                    autocomplete="off"
                    wire:model.live.debounce.300ms="search"
                >

                @if ($searchTerm !== '')
                    <button
                        type="button"
                        class="cp-payments-search__clear"
                        wire:click="$set('search', '')"
                        aria-label="Limpiar búsqueda"
                        title="Limpiar búsqueda"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18"></path>
                            <path d="m6 6 12 12"></path>
                        </svg>
                    </button>
                @endif
            </div>

            <div class="cp-payments-filter">
                <select
                    class="cp-payments-filter__select"
                    aria-label="Filtrar por tipo"
                    wire:model.live="typeFilter"
                >
                    <option value="">Todos los tipos</option>
                    @foreach ($types ?? [] as $typeKey => $typeLabel)
                        <option value="{{ $typeKey }}">{{ $typeLabel }}</option>
                    @endforeach
                </select>
                <svg class="cp-payments-filter__chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m6 9 6 6 6-6"></path>
                </svg>
            </div>

            <div class="cp-payments-filter">
                <select
                    class="cp-payments-filter__select"
                    aria-label="Filtrar por estado"
                    wire:model.live="statusFilter"
                >
                    <option value="">Estado: Todos</option>
                    <option value="1">Solo activos</option>
                    <option value="0">Inactivos</option>
                </select>
                <svg class="cp-payments-filter__chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m6 9 6 6 6-6"></path>
                </svg>
            </div>

            @if ($hasActiveFilters)
                <div class="cp-payments-toolbar__reset">
                    <button
                        type="button"
                        class="cp-payments-reset-btn"
                        wire:click="resetFilters"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18"></path>
                            <path d="m6 6 12 12"></path>
                        </svg>
                        <span>Limpiar filtros</span>
                    </button>
                </div>
            @endif
        </div>

        @if ($items->isEmpty())
            <div class="cp-payments-empty" role="status">
                <div class="cp-payments-empty__icon" aria-hidden="true">
                    @if ($hasActiveFilters)
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m20 20-3.5-3.5"></path>
                            <path d="M8.5 11h5"></path>
                        </svg>
                    @else
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="20" height="14" x="2" y="5" rx="2"></rect>
                            <line x1="2" x2="22" y1="10" y2="10"></line>
                        </svg>
                    @endif
                </div>

                @if ($hasActiveFilters)
                    <h2 class="cp-payments-empty__title">No se encontraron métodos de pago</h2>
                    <p class="cp-payments-empty__description">
                        No encontramos métodos de pago que coincidan con tu búsqueda o filtros actuales. Prueba ajustándolos o limpia los filtros.
                    </p>
                    <button
                        type="button"
                        class="cp-payments-empty__action"
                        wire:click="resetFilters"
                    >
                        Limpiar filtros
                    </button>
                @else
                    <h2 class="cp-payments-empty__title">Aún no hay métodos de pago</h2>
                    <p class="cp-payments-empty__description">
                        Agrega tus opciones de pago para mostrarlas a tus clientes al finalizar sus pedidos.
                    </p>
                @endif
            </div>
        @else
            <section
                class="cp-payments-grid"
                aria-label="Métodos de pago"
                wire:loading.class="cp-payments-grid--loading"
                wire:target="search, typeFilter, statusFilter, resetFilters"
            >
                @foreach ($items as $method)
                    @php
                        $fields = $method->formattedFields();
                        $visibleFields = array_slice($fields, 0, 3);
                        $hasInstructions = filled($method->instructions);
                        $canEdit = PaymentMethodResource::canEdit($method);
                        $canDelete = PaymentMethodResource::canDelete($method);
                    @endphp

                    <article wire:key="payment-method-card-{{ $method->getKey() }}" class="cp-payment-card">
                        <header class="cp-payment-card__header">
                            <div class="cp-payment-card__identity">
                                <span class="cp-payment-card__label">Nombre</span>
                                <h2 class="cp-payment-card__title">{{ $method->label }}</h2>

                                @if (($isSuperAdmin ?? false) && $method->company)
                                    <span class="cp-payment-card__company" title="{{ $method->company->name }}">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 9 5 4h14l2 5"></path>
                                            <path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"></path>
                                            <path d="M5 12v8h14v-8"></path>
                                        </svg>
                                        <span class="cp-payment-card__company-name">{{ $method->company->name }}</span>
                                    </span>
                                @endif
                            </div>

                            <span class="cp-payment-card__type-badge" title="{{ $method->typeLabel() }}">
                                {{ $method->typeLabel() }}
                            </span>
                        </header>

                        @if (! empty($visibleFields))
                            <div class="cp-payment-card__summary">
                                <ul class="cp-payment-card__fields">
                                    @foreach ($visibleFields as $field)
                                        <li class="cp-payment-card__field" title="{{ $field['label'] }}: {{ $field['value'] }}">
                                            <span class="cp-payment-card__field-label">{{ $field['label'] }}:</span>
                                            <span class="cp-payment-card__field-value">{{ $field['value'] }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @elseif ($hasInstructions)
                            <div class="cp-payment-card__summary">
                                <p class="cp-payment-card__instructions">{{ $method->instructions }}</p>
                            </div>
                        @endif

                        <dl class="cp-payment-card__metrics">
                            <div class="cp-payment-card__metric">
                                <dt class="cp-payment-card__label">Moneda</dt>
                                <dd class="cp-payment-card__value">
                                    <span class="cp-payment-card__pill">{{ $method->currency ?: '—' }}</span>
                                </dd>
                            </div>

                            <div class="cp-payment-card__metric">
                                <dt class="cp-payment-card__label">Orden</dt>
                                <dd class="cp-payment-card__value">
                                    <span class="cp-payment-card__pill">{{ $method->sort_order ?? 0 }}</span>
                                </dd>
                            </div>

                            <div class="cp-payment-card__metric">
                                <dt class="cp-payment-card__label">Activo</dt>
                                <dd class="cp-payment-card__value">
                                    <button
                                        type="button"
                                        role="switch"
                                        aria-checked="{{ $method->is_active ? 'true' : 'false' }}"
                                        aria-label="Cambiar estado activo de {{ $method->label }}"
                                        class="cp-payment-card__switch {{ $method->is_active ? 'is-on' : '' }}"
                                        @if ($canEdit)
                                            wire:click="toggleActive('{{ $method->getKey() }}')"
                                            wire:loading.attr="disabled"
                                            wire:target="toggleActive('{{ $method->getKey() }}')"
                                        @else
                                            disabled
                                        @endif
                                    >
                                        <span class="cp-payment-card__switch-thumb" aria-hidden="true"></span>
                                    </button>
                                </dd>
                            </div>
                        </dl>

                        @if ($canEdit || $canDelete)
                            <footer class="cp-payment-card__footer">
                                @if ($canEdit)
                                    <a
                                        href="{{ PaymentMethodResource::getUrl('edit', ['record' => $method]) }}"
                                        class="cp-payment-card__action cp-payment-card__action--edit"
                                        aria-label="Editar {{ $method->label }}"
                                    >
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z"></path>
                                        </svg>
                                        <span>Editar</span>
                                    </a>
                                @endif

                                @if ($canDelete)
                                    <button
                                        type="button"
                                        class="cp-payment-card__action cp-payment-card__action--delete"
                                        wire:click="mountAction('deletePaymentMethod', { record: '{{ $method->getKey() }}', name: @js($method->label) })"
                                        aria-label="Borrar {{ $method->label }}"
                                    >
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 6h18"></path>
                                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path>
                                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path>
                                            <line x1="10" x2="10" y1="11" y2="17"></line>
                                            <line x1="14" x2="14" y1="11" y2="17"></line>
                                        </svg>
                                        <span>Borrar</span>
                                    </button>
                                @endif
                            </footer>
                        @endif
                    </article>
                @endforeach
            </section>

            <x-infinite-scroll :has-more="$hasMore" />
        @endif
    </div>

    <x-filament-actions::modals />
</x-filament-panels::page>
