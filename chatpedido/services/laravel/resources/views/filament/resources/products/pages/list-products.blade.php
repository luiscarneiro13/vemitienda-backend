@php
    use App\Filament\Resources\Products\ProductResource;
    use Illuminate\Support\Number;

    $searchTerm = trim((string) ($search ?? ''));
    $categoryFilterValue = (string) ($categoryFilter ?? '');
    $availabilityFilterValue = (string) ($availabilityFilter ?? '');
    $hasActiveFilters = $searchTerm !== '' || $categoryFilterValue !== '' || $availabilityFilterValue !== '';
@endphp

<x-filament-panels::page class="cp-products-page">
    <style>
        .cp-products-page {
            --cp-prod-bg: #ffffff;
            --cp-prod-border: #e5e7eb;
            --cp-prod-border-hover: #d1d5db;
            --cp-prod-text: #111827;
            --cp-prod-muted: #6b7280;
            --cp-prod-pill-bg: #f3f4f6;
            --cp-prod-pill-text: #111827;
            --cp-prod-accent: #7c3aed;
            --cp-prod-accent-hover-bg: #f3f4f6;
            --cp-prod-accent-ring: rgba(124, 58, 237, 0.16);
            --cp-prod-positive: #5bb800;
            --cp-prod-danger: #dc2626;
            --cp-prod-danger-hover-bg: rgba(220, 38, 38, 0.08);
            --cp-prod-toggle-off: #d1d5db;
            --cp-prod-toggle-on: #7c3aed;
            --cp-prod-toggle-thumb: #ffffff;
            --cp-prod-shadow: 0 1px 2px rgba(17, 24, 39, 0.05);
            --cp-prod-shadow-hover: 0 4px 12px rgba(17, 24, 39, 0.08);
        }

        .dark .cp-products-page {
            --cp-prod-bg: #242034;
            --cp-prod-border: #2e293d;
            --cp-prod-border-hover: #3f3854;
            --cp-prod-text: #f9fafb;
            --cp-prod-muted: #9ca3af;
            --cp-prod-pill-bg: #2e293d;
            --cp-prod-pill-text: #f3f4f6;
            --cp-prod-accent: #a78bfa;
            --cp-prod-accent-hover-bg: rgba(167, 139, 250, 0.12);
            --cp-prod-accent-ring: rgba(167, 139, 250, 0.22);
            --cp-prod-positive: #65c400;
            --cp-prod-danger: #f87171;
            --cp-prod-danger-hover-bg: rgba(248, 113, 113, 0.12);
            --cp-prod-toggle-off: #3f3854;
            --cp-prod-toggle-on: #7c3aed;
            --cp-prod-toggle-thumb: #ffffff;
            --cp-prod-shadow: 0 1px 2px rgba(0, 0, 0, 0.24);
            --cp-prod-shadow-hover: 0 6px 16px rgba(0, 0, 0, 0.34);
        }

        .cp-products-wrapper {
            display: flex;
            flex-direction: column;
            gap: 16px;
            inline-size: 100%;
        }

        /* Barra de herramientas: grid de 12 columnas */
        .cp-products-toolbar {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 12px;
            align-items: center;
            inline-size: 100%;
        }

        @media (min-width: 640px) {
            .cp-products-toolbar {
                gap: 16px;
            }
        }

        .cp-products-search {
            position: relative;
            grid-column: span 12 / span 12;
            inline-size: 100%;
        }

        @media (min-width: 1024px) {
            .cp-products-search {
                grid-column: span 3 / span 3;
            }
        }

        .cp-products-search__icon {
            position: absolute;
            inset-inline-start: 14px;
            inset-block-start: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            color: var(--cp-prod-muted);
            pointer-events: none;
            display: block;
        }

        .cp-products-search__input {
            display: block;
            inline-size: 100%;
            min-block-size: 44px;
            padding-block: 10px;
            padding-inline-start: 42px;
            padding-inline-end: 40px;
            border-radius: 12px;
            border: 1px solid var(--cp-prod-border);
            background-color: var(--cp-prod-bg);
            color: var(--cp-prod-text);
            font-size: 14px;
            line-height: 1.4;
            box-shadow: var(--cp-prod-shadow);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .cp-products-search__input::placeholder {
            color: var(--cp-prod-muted);
        }

        .cp-products-search__input::-webkit-search-cancel-button {
            -webkit-appearance: none;
            appearance: none;
        }

        .cp-products-search__input:focus {
            outline: none;
            border-color: var(--cp-prod-accent);
            box-shadow: 0 0 0 3px var(--cp-prod-accent-ring);
        }

        .cp-products-search__clear {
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
            color: var(--cp-prod-muted);
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .cp-products-search__clear:hover {
            background-color: var(--cp-prod-accent-hover-bg);
            color: var(--cp-prod-text);
        }

        .cp-products-search__clear:focus-visible {
            outline: 2px solid var(--cp-prod-accent);
            outline-offset: 1px;
        }

        .cp-products-search__clear svg {
            display: block;
            width: 16px;
            height: 16px;
        }

        /* Selectores de filtro */
        .cp-products-filter {
            position: relative;
            grid-column: span 12 / span 12;
            inline-size: 100%;
        }

        @media (min-width: 640px) {
            .cp-products-filter {
                grid-column: span 6 / span 6;
            }
        }

        @media (min-width: 1024px) {
            .cp-products-filter {
                grid-column: span 3 / span 3;
            }
        }

        .cp-products-filter__select {
            display: block;
            inline-size: 100%;
            min-block-size: 44px;
            padding-block: 10px;
            padding-inline-start: 14px;
            padding-inline-end: 36px;
            border-radius: 12px;
            border: 1px solid var(--cp-prod-border);
            background-color: var(--cp-prod-bg);
            color: var(--cp-prod-text);
            font-size: 14px;
            line-height: 1.4;
            box-shadow: var(--cp-prod-shadow);
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .cp-products-filter__select:focus {
            outline: none;
            border-color: var(--cp-prod-accent);
            box-shadow: 0 0 0 3px var(--cp-prod-accent-ring);
        }

        .cp-products-filter__chevron {
            position: absolute;
            inset-inline-end: 12px;
            inset-block-start: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: var(--cp-prod-muted);
            pointer-events: none;
            display: block;
        }

        /* Botón discreto limpiar filtros */
        .cp-products-toolbar__reset {
            grid-column: span 12 / span 12;
            display: flex;
            align-items: center;
        }

        @media (min-width: 1024px) {
            .cp-products-toolbar__reset {
                grid-column: span 3 / span 3;
                justify-content: flex-start;
            }
        }

        .cp-products-reset-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-block-size: 40px;
            padding: 8px 12px;
            border-radius: 10px;
            border: 1px solid var(--cp-prod-border);
            background-color: transparent;
            color: var(--cp-prod-muted);
            font-size: 13px;
            font-weight: 500;
            line-height: 1.3;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .cp-products-reset-btn:hover {
            background-color: var(--cp-prod-accent-hover-bg);
            border-color: var(--cp-prod-border-hover);
            color: var(--cp-prod-text);
        }

        .cp-products-reset-btn:focus-visible {
            outline: 2px solid var(--cp-prod-accent);
            outline-offset: 2px;
        }

        .cp-products-reset-btn svg {
            display: block;
            width: 15px;
            height: 15px;
            flex-shrink: 0;
        }

        /* Grilla responsiva de cards */
        .cp-products-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
            transition: opacity 0.15s ease;
        }

        .cp-products-grid--loading {
            opacity: 0.6;
        }

        @media (min-width: 640px) {
            .cp-products-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 16px;
            }
        }

        @media (min-width: 1280px) {
            .cp-products-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 16px;
            }
        }

        @media (min-width: 1536px) {
            .cp-products-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 16px;
            }
        }

        /* Card individual de producto */
        .cp-product-card {
            background-color: var(--cp-prod-bg);
            border: 1px solid var(--cp-prod-border);
            border-radius: 12px;
            box-shadow: var(--cp-prod-shadow);
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            min-inline-size: 0;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .cp-product-card:hover {
            border-color: var(--cp-prod-border-hover);
            box-shadow: var(--cp-prod-shadow-hover);
        }

        /* Cabecera */
        .cp-product-card__header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .cp-product-card__main {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            min-inline-size: 0;
            flex: 1 1 auto;
        }

        .cp-product-card__avatar {
            width: 44px;
            height: 44px;
            border-radius: 9999px;
            overflow: hidden;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: var(--cp-prod-pill-bg);
            border: 1px solid var(--cp-prod-border);
            color: var(--cp-prod-muted);
        }

        .cp-product-card__thumb {
            width: 44px;
            height: 44px;
            border-radius: 9999px;
            object-fit: cover;
            display: block;
        }

        .cp-product-card__avatar-icon {
            display: block;
            width: 20px;
            height: 20px;
        }

        .cp-product-card__identity {
            display: flex;
            flex-direction: column;
            gap: 3px;
            min-inline-size: 0;
            flex: 1 1 auto;
        }

        .cp-product-card__category {
            margin: 0;
            font-size: 11px;
            font-weight: 500;
            line-height: 1.3;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--cp-prod-muted);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .cp-product-card__title {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.4;
            color: var(--cp-prod-text);
            overflow-wrap: anywhere;
        }

        .cp-product-card__company {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            align-self: flex-start;
            margin-block-start: 2px;
            padding: 2px 8px;
            border-radius: 9999px;
            background-color: var(--cp-prod-pill-bg);
            color: var(--cp-prod-muted);
            font-size: 11px;
            font-weight: 500;
            line-height: 1.4;
            max-inline-size: 100%;
        }

        .cp-product-card__company-name {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .cp-product-card__company svg {
            display: block;
            width: 12px;
            height: 12px;
            flex-shrink: 0;
        }

        .cp-product-card__price {
            flex-shrink: 0;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.35;
            color: var(--cp-prod-text);
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        /* Cuerpo: grilla de 3 columnas */
        .cp-product-card__metrics {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin: 0;
            margin-block-start: auto;
            padding-block-start: 12px;
            border-top: 1px solid var(--cp-prod-border);
        }

        .cp-product-card__metric {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 6px;
            min-inline-size: 0;
        }

        .cp-product-card__label {
            margin: 0;
            font-size: 11px;
            font-weight: 500;
            line-height: 1.3;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--cp-prod-muted);
        }

        .cp-product-card__value {
            margin: 0;
            min-block-size: 22px;
            display: inline-flex;
            align-items: center;
        }

        .cp-product-card__status-icon {
            display: block;
            width: 20px;
            height: 20px;
        }

        .cp-product-card__status-icon--yes {
            color: var(--cp-prod-positive);
        }

        .cp-product-card__status-icon--no {
            color: var(--cp-prod-danger);
        }

        /* Toggle switch interactivo morado */
        .cp-product-card__switch {
            position: relative;
            display: inline-flex;
            align-items: center;
            width: 40px;
            height: 22px;
            padding: 2px;
            border: 0;
            border-radius: 9999px;
            background-color: var(--cp-prod-toggle-off);
            cursor: pointer;
            flex-shrink: 0;
            transition: background-color 0.18s ease, opacity 0.15s ease;
        }

        .cp-product-card__switch.is-on {
            background-color: var(--cp-prod-toggle-on);
        }

        .cp-product-card__switch:focus-visible {
            outline: 2px solid var(--cp-prod-accent);
            outline-offset: 2px;
        }

        .cp-product-card__switch:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }

        .cp-product-card__switch-thumb {
            display: block;
            width: 18px;
            height: 18px;
            border-radius: 9999px;
            background-color: var(--cp-prod-toggle-thumb);
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
            transform: translateX(0);
            transition: transform 0.18s ease;
        }

        .cp-product-card__switch.is-on .cp-product-card__switch-thumb {
            transform: translateX(18px);
        }

        /* Pie de acciones */
        .cp-product-card__footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            padding-block-start: 12px;
            border-top: 1px solid var(--cp-prod-border);
        }

        .cp-product-card__action {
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

        .cp-product-card__action svg {
            display: block;
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .cp-product-card__action--edit {
            color: var(--cp-prod-accent);
        }

        .cp-product-card__action--edit:hover {
            background-color: var(--cp-prod-accent-hover-bg);
        }

        .cp-product-card__action--edit:focus-visible {
            outline: 2px solid var(--cp-prod-accent);
            outline-offset: 2px;
        }

        .cp-product-card__action--delete {
            color: var(--cp-prod-danger);
        }

        .cp-product-card__action--delete:hover {
            background-color: var(--cp-prod-danger-hover-bg);
        }

        .cp-product-card__action--delete:focus-visible {
            outline: 2px solid var(--cp-prod-danger);
            outline-offset: 2px;
        }

        /* Estado vacío */
        .cp-products-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 10px;
            padding: 44px 20px;
            border-radius: 12px;
            border: 1px dashed var(--cp-prod-border);
            background-color: var(--cp-prod-bg);
            box-shadow: var(--cp-prod-shadow);
        }

        .cp-products-empty__icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            border-radius: 9999px;
            background-color: var(--cp-prod-pill-bg);
            color: var(--cp-prod-muted);
        }

        .cp-products-empty__icon svg {
            display: block;
            width: 24px;
            height: 24px;
        }

        .cp-products-empty__title {
            margin: 0;
            font-size: 15px;
            font-weight: 600;
            color: var(--cp-prod-text);
        }

        .cp-products-empty__description {
            margin: 0;
            max-inline-size: 400px;
            font-size: 13px;
            line-height: 1.5;
            color: var(--cp-prod-muted);
        }

        .cp-products-empty__action {
            margin-block-start: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 7px 14px;
            border-radius: 10px;
            border: 1px solid var(--cp-prod-border);
            background-color: transparent;
            color: var(--cp-prod-accent);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .cp-products-empty__action:hover {
            background-color: var(--cp-prod-accent-hover-bg);
        }

        .cp-products-empty__action:focus-visible {
            outline: 2px solid var(--cp-prod-accent);
            outline-offset: 2px;
        }

        @media (prefers-reduced-motion: reduce) {
            .cp-products-search__input,
            .cp-products-search__clear,
            .cp-products-filter__select,
            .cp-products-reset-btn,
            .cp-products-grid,
            .cp-product-card,
            .cp-product-card__switch,
            .cp-product-card__switch-thumb,
            .cp-product-card__action,
            .cp-products-empty__action {
                transition: none;
            }
        }
    </style>

    <div class="cp-products-wrapper">
        <div class="cp-products-toolbar">
            <div class="cp-products-search">
                <svg class="cp-products-search__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m20 20-3.5-3.5"></path>
                </svg>

                <input
                    type="search"
                    class="cp-products-search__input"
                    placeholder="Buscar producto"
                    aria-label="Buscar productos"
                    autocomplete="off"
                    wire:model.live.debounce.300ms="search"
                >

                @if ($searchTerm !== '')
                    <button
                        type="button"
                        class="cp-products-search__clear"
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

            <div class="cp-products-filter">
                <select
                    class="cp-products-filter__select"
                    aria-label="Filtrar por categoría"
                    wire:model.live="categoryFilter"
                >
                    <option value="">Todas las categorías</option>
                    @foreach ($categories ?? [] as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </select>
                <svg class="cp-products-filter__chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m6 9 6 6 6-6"></path>
                </svg>
            </div>

            <div class="cp-products-filter">
                <select
                    class="cp-products-filter__select"
                    aria-label="Filtrar por disponibilidad"
                    wire:model.live="availabilityFilter"
                >
                    <option value="">Disponibilidad: Todas</option>
                    <option value="1">Solo disponibles</option>
                    <option value="0">No disponibles</option>
                </select>
                <svg class="cp-products-filter__chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m6 9 6 6 6-6"></path>
                </svg>
            </div>

            @if ($hasActiveFilters)
                <div class="cp-products-toolbar__reset">
                    <button
                        type="button"
                        class="cp-products-reset-btn"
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

        @if ($products->isEmpty())
            <div class="cp-products-empty" role="status">
                <div class="cp-products-empty__icon" aria-hidden="true">
                    @if ($hasActiveFilters)
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m20 20-3.5-3.5"></path>
                            <path d="M8.5 11h5"></path>
                        </svg>
                    @else
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path>
                            <path d="M3 6h18"></path>
                            <path d="M16 10a4 4 0 0 1-8 0"></path>
                        </svg>
                    @endif
                </div>

                @if ($hasActiveFilters)
                    <h2 class="cp-products-empty__title">No se encontraron productos</h2>
                    <p class="cp-products-empty__description">
                        No encontramos productos que coincidan con tu búsqueda o filtros actuales. Prueba ajustándolos o limpia los filtros.
                    </p>
                    <button
                        type="button"
                        class="cp-products-empty__action"
                        wire:click="resetFilters"
                    >
                        Limpiar filtros
                    </button>
                @else
                    <h2 class="cp-products-empty__title">Aún no hay productos en el catálogo</h2>
                    <p class="cp-products-empty__description">
                        Agrega tu primer plato o producto para que aparezca en el menú público de WhatsApp.
                    </p>
                @endif
            </div>
        @else
            <section
                class="cp-products-grid"
                aria-label="Productos"
                wire:loading.class="cp-products-grid--loading"
                wire:target="search, categoryFilter, availabilityFilter, resetFilters"
            >
                @foreach ($products as $product)
                    @php
                        $imageUrl = $product->imageUrl();
                        $canEdit = ProductResource::canEdit($product);
                        $canDelete = ProductResource::canDelete($product);
                    @endphp

                    <article wire:key="product-card-{{ $product->getKey() }}" class="cp-product-card">
                        <header class="cp-product-card__header">
                            <div class="cp-product-card__main">
                                <div class="cp-product-card__avatar">
                                    @if ($imageUrl)
                                        <img
                                            src="{{ $imageUrl }}"
                                            alt="{{ $product->name }}"
                                            class="cp-product-card__thumb"
                                            loading="lazy"
                                            decoding="async"
                                        >
                                    @else
                                        <svg class="cp-product-card__avatar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path>
                                            <path d="M3 6h18"></path>
                                            <path d="M16 10a4 4 0 0 1-8 0"></path>
                                        </svg>
                                    @endif
                                </div>

                                <div class="cp-product-card__identity">
                                    <span class="cp-product-card__category">
                                        {{ $product->category?->name ?? 'Sin categoría' }}
                                    </span>
                                    <h2 class="cp-product-card__title">{{ $product->name }}</h2>

                                    @if ($isSuperAdmin && $product->catalog?->company)
                                        <span class="cp-product-card__company" title="{{ $product->catalog->company->name }}">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M3 9 5 4h14l2 5"></path>
                                                <path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"></path>
                                                <path d="M5 12v8h14v-8"></path>
                                            </svg>
                                            <span class="cp-product-card__company-name">{{ $product->catalog->company->name }}</span>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <span class="cp-product-card__price">
                                {{ Number::currency((float) $product->price, $product->company?->currency ?: 'USD') }}
                            </span>
                        </header>

                        <dl class="cp-product-card__metrics">
                            <div class="cp-product-card__metric">
                                <dt class="cp-product-card__label">Destacado</dt>
                                <dd class="cp-product-card__value">
                                    @if ($product->is_featured)
                                        <span role="img" aria-label="Sí" title="Sí">
                                            <svg class="cp-product-card__status-icon cp-product-card__status-icon--yes" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm13.36-1.814a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    @else
                                        <span role="img" aria-label="No" title="No">
                                            <svg class="cp-product-card__status-icon cp-product-card__status-icon--no" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <circle cx="12" cy="12" r="9.25"></circle>
                                                <path d="m15 9-6 6"></path>
                                                <path d="m9 9 6 6"></path>
                                            </svg>
                                        </span>
                                    @endif
                                </dd>
                            </div>

                            <div class="cp-product-card__metric">
                                <dt class="cp-product-card__label">Visible</dt>
                                <dd class="cp-product-card__value">
                                    @if ($product->is_active)
                                        <span role="img" aria-label="Sí" title="Sí">
                                            <svg class="cp-product-card__status-icon cp-product-card__status-icon--yes" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm13.36-1.814a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    @else
                                        <span role="img" aria-label="No" title="No">
                                            <svg class="cp-product-card__status-icon cp-product-card__status-icon--no" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <circle cx="12" cy="12" r="9.25"></circle>
                                                <path d="m15 9-6 6"></path>
                                                <path d="m9 9 6 6"></path>
                                            </svg>
                                        </span>
                                    @endif
                                </dd>
                            </div>

                            <div class="cp-product-card__metric">
                                <dt class="cp-product-card__label">Disponible</dt>
                                <dd class="cp-product-card__value">
                                    <button
                                        type="button"
                                        role="switch"
                                        aria-checked="{{ $product->is_available ? 'true' : 'false' }}"
                                        aria-label="Cambiar disponibilidad de {{ $product->name }}"
                                        class="cp-product-card__switch {{ $product->is_available ? 'is-on' : '' }}"
                                        @if ($canEdit)
                                            wire:click="toggleAvailability('{{ $product->getKey() }}')"
                                            wire:loading.attr="disabled"
                                            wire:target="toggleAvailability('{{ $product->getKey() }}')"
                                        @else
                                            disabled
                                        @endif
                                    >
                                        <span class="cp-product-card__switch-thumb" aria-hidden="true"></span>
                                    </button>
                                </dd>
                            </div>
                        </dl>

                        @if ($canEdit || $canDelete)
                            <footer class="cp-product-card__footer">
                                @if ($canEdit)
                                    <a
                                        href="{{ ProductResource::getUrl('edit', ['record' => $product]) }}"
                                        class="cp-product-card__action cp-product-card__action--edit"
                                        aria-label="Editar {{ $product->name }}"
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
                                        class="cp-product-card__action cp-product-card__action--delete"
                                        wire:click="mountAction('deleteProduct', { record: '{{ $product->getKey() }}', name: @js($product->name) })"
                                        aria-label="Borrar {{ $product->name }}"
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
