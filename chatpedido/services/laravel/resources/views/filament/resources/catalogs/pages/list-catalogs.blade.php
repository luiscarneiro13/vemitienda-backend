@php
    use App\Filament\Resources\Catalogs\CatalogResource;

    $searchTerm = trim((string) ($search ?? ''));
@endphp

<x-filament-panels::page class="cp-catalogs-page">
    <style>
        .cp-catalogs-page {
            --cp-cat-bg: #ffffff;
            --cp-cat-border: #e5e7eb;
            --cp-cat-border-hover: #d1d5db;
            --cp-cat-text: #111827;
            --cp-cat-muted: #6b7280;
            --cp-cat-pill-bg: #f3f4f6;
            --cp-cat-pill-text: #111827;
            --cp-cat-accent: #7c3aed;
            --cp-cat-accent-hover-bg: #f3f4f6;
            --cp-cat-accent-ring: rgba(124, 58, 237, 0.16);
            --cp-cat-positive: #5bb800;
            --cp-cat-negative: #9ca3af;
            --cp-cat-shadow: 0 1px 2px rgba(17, 24, 39, 0.05);
            --cp-cat-shadow-hover: 0 4px 12px rgba(17, 24, 39, 0.08);
        }

        .dark .cp-catalogs-page {
            --cp-cat-bg: #242034;
            --cp-cat-border: #2e293d;
            --cp-cat-border-hover: #3f3854;
            --cp-cat-text: #f9fafb;
            --cp-cat-muted: #9ca3af;
            --cp-cat-pill-bg: #2e293d;
            --cp-cat-pill-text: #f3f4f6;
            --cp-cat-accent: #a78bfa;
            --cp-cat-accent-hover-bg: rgba(167, 139, 250, 0.12);
            --cp-cat-accent-ring: rgba(167, 139, 250, 0.22);
            --cp-cat-positive: #65c400;
            --cp-cat-negative: #6b7280;
            --cp-cat-shadow: 0 1px 2px rgba(0, 0, 0, 0.24);
            --cp-cat-shadow-hover: 0 6px 16px rgba(0, 0, 0, 0.34);
        }

        .cp-catalogs-wrapper {
            display: flex;
            flex-direction: column;
            gap: 16px;
            inline-size: 100%;
        }

        /* Barra de herramientas / búsqueda (3 cols en pantallas grandes sobre grid de 12) */
        .cp-catalogs-toolbar {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 16px;
            inline-size: 100%;
        }

        .cp-catalogs-search {
            position: relative;
            grid-column: span 12 / span 12;
            inline-size: 100%;
        }

        @media (min-width: 1024px) {
            .cp-catalogs-search {
                grid-column: span 3 / span 3;
            }
        }

        .cp-catalogs-search__icon {
            position: absolute;
            inset-inline-start: 14px;
            inset-block-start: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            color: var(--cp-cat-muted);
            pointer-events: none;
            display: block;
        }

        .cp-catalogs-search__input {
            display: block;
            inline-size: 100%;
            min-block-size: 44px;
            padding-block: 10px;
            padding-inline-start: 42px;
            padding-inline-end: 40px;
            border-radius: 12px;
            border: 1px solid var(--cp-cat-border);
            background-color: var(--cp-cat-bg);
            color: var(--cp-cat-text);
            font-size: 14px;
            line-height: 1.4;
            box-shadow: var(--cp-cat-shadow);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .cp-catalogs-search__input::placeholder {
            color: var(--cp-cat-muted);
        }

        .cp-catalogs-search__input::-webkit-search-cancel-button {
            -webkit-appearance: none;
            appearance: none;
        }

        .cp-catalogs-search__input:focus {
            outline: none;
            border-color: var(--cp-cat-accent);
            box-shadow: 0 0 0 3px var(--cp-cat-accent-ring);
        }

        .cp-catalogs-search__clear {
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
            color: var(--cp-cat-muted);
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .cp-catalogs-search__clear:hover {
            background-color: var(--cp-cat-accent-hover-bg);
            color: var(--cp-cat-text);
        }

        .cp-catalogs-search__clear:focus-visible {
            outline: 2px solid var(--cp-cat-accent);
            outline-offset: 1px;
        }

        .cp-catalogs-search__clear svg {
            display: block;
            width: 16px;
            height: 16px;
        }

        /* Grilla responsiva de cards */
        .cp-catalogs-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
            transition: opacity 0.15s ease;
        }

        .cp-catalogs-grid--loading {
            opacity: 0.6;
        }

        @media (min-width: 640px) {
            .cp-catalogs-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 16px;
            }
        }

        @media (min-width: 1280px) {
            .cp-catalogs-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 16px;
            }
        }

        @media (min-width: 1536px) {
            .cp-catalogs-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 16px;
            }
        }

        /* Card individual */
        .cp-catalog-card {
            background-color: var(--cp-cat-bg);
            border: 1px solid var(--cp-cat-border);
            border-radius: 12px;
            box-shadow: var(--cp-cat-shadow);
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            min-inline-size: 0;
            transition: border-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
        }

        .cp-catalog-card:hover {
            border-color: var(--cp-cat-border-hover);
            box-shadow: var(--cp-cat-shadow-hover);
        }

        .cp-catalog-card__header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .cp-catalog-card__identity {
            display: flex;
            flex-direction: column;
            gap: 4px;
            min-inline-size: 0;
            flex: 1 1 auto;
        }

        .cp-catalog-card__label {
            margin: 0;
            font-size: 12px;
            font-weight: 500;
            line-height: 1.3;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--cp-cat-muted);
        }

        .cp-catalog-card__title {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.4;
            color: var(--cp-cat-text);
            overflow-wrap: anywhere;
        }

        .cp-catalog-card__company {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            align-self: flex-start;
            margin-block-start: 2px;
            padding: 2px 8px;
            border-radius: 9999px;
            background-color: var(--cp-cat-pill-bg);
            color: var(--cp-cat-muted);
            font-size: 11px;
            font-weight: 500;
            line-height: 1.4;
            max-inline-size: 100%;
        }

        .cp-catalog-card__company-name {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .cp-catalog-card__company svg {
            display: block;
            width: 12px;
            height: 12px;
            flex-shrink: 0;
        }

        .cp-catalog-card__edit {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 8px;
            border-radius: 8px;
            color: var(--cp-cat-accent);
            font-size: 13px;
            font-weight: 600;
            line-height: 1.4;
            text-decoration: none;
            flex-shrink: 0;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .cp-catalog-card__edit:hover {
            background-color: var(--cp-cat-accent-hover-bg);
        }

        .cp-catalog-card__edit:focus-visible {
            outline: 2px solid var(--cp-cat-accent);
            outline-offset: 2px;
        }

        .cp-catalog-card__edit svg {
            display: block;
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .cp-catalog-card__footer {
            margin-block-start: auto;
            padding-block-start: 12px;
            border-top: 1px solid var(--cp-cat-border);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
        }

        /* Atributos 2x2 */
        .cp-catalog-card__metrics {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin: 0;
            margin-block-start: auto;
            padding-block-start: 12px;
            border-top: 1px solid var(--cp-cat-border);
        }

        .cp-catalog-card__metric {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 6px;
            min-inline-size: 0;
        }

        .cp-catalog-card__value {
            margin: 0;
            display: inline-flex;
            align-items: center;
        }

        .cp-catalog-card__status-icon {
            display: block;
            width: 20px;
            height: 20px;
        }

        .cp-catalog-card__status-icon--yes {
            color: var(--cp-cat-positive);
        }

        .cp-catalog-card__status-icon--no {
            color: var(--cp-cat-negative);
        }

        .cp-catalog-card__pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 4px 10px;
            border-radius: 9999px;
            background-color: var(--cp-cat-pill-bg);
            color: var(--cp-cat-pill-text);
            font-size: 13px;
            font-weight: 600;
            line-height: 1.2;
            font-variant-numeric: tabular-nums;
        }

        /* Estado vacío */
        .cp-catalogs-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 10px;
            padding: 44px 20px;
            border-radius: 12px;
            border: 1px dashed var(--cp-cat-border);
            background-color: var(--cp-cat-bg);
            box-shadow: var(--cp-cat-shadow);
        }

        .cp-catalogs-empty__icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            border-radius: 9999px;
            background-color: var(--cp-cat-pill-bg);
            color: var(--cp-cat-muted);
        }

        .cp-catalogs-empty__icon svg {
            display: block;
            width: 24px;
            height: 24px;
        }

        .cp-catalogs-empty__title {
            margin: 0;
            font-size: 15px;
            font-weight: 600;
            color: var(--cp-cat-text);
        }

        .cp-catalogs-empty__description {
            margin: 0;
            max-inline-size: 380px;
            font-size: 13px;
            line-height: 1.5;
            color: var(--cp-cat-muted);
        }

        .cp-catalogs-empty__action {
            margin-block-start: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 7px 14px;
            border-radius: 10px;
            border: 1px solid var(--cp-cat-border);
            background-color: transparent;
            color: var(--cp-cat-accent);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .cp-catalogs-empty__action:hover {
            background-color: var(--cp-cat-accent-hover-bg);
        }

        .cp-catalogs-empty__action:focus-visible {
            outline: 2px solid var(--cp-cat-accent);
            outline-offset: 2px;
        }

        @media (prefers-reduced-motion: reduce) {
            .cp-catalogs-search__input,
            .cp-catalogs-search__clear,
            .cp-catalogs-grid,
            .cp-catalog-card,
            .cp-catalog-card__edit,
            .cp-catalogs-empty__action {
                transition: none;
            }
        }
    </style>

    <div class="cp-catalogs-wrapper">
        <div class="cp-catalogs-toolbar">
            <div class="cp-catalogs-search">
            <svg class="cp-catalogs-search__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7"></circle>
                <path d="m20 20-3.5-3.5"></path>
            </svg>

            <input
                type="search"
                class="cp-catalogs-search__input"
                placeholder="Buscar"
                aria-label="Buscar catálogos"
                autocomplete="off"
                wire:model.live.debounce.300ms="search"
            >

            @if ($searchTerm !== '')
                <button
                    type="button"
                    class="cp-catalogs-search__clear"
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
        </div>

        @if ($catalogs->isEmpty())
            <div class="cp-catalogs-empty" role="status">
                <div class="cp-catalogs-empty__icon" aria-hidden="true">
                    @if ($searchTerm !== '')
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m20 20-3.5-3.5"></path>
                            <path d="M8.5 11h5"></path>
                        </svg>
                    @else
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"></path>
                        </svg>
                    @endif
                </div>

                @if ($searchTerm !== '')
                    <h2 class="cp-catalogs-empty__title">Sin resultados para «{{ $searchTerm }}»</h2>
                    <p class="cp-catalogs-empty__description">
                        No encontramos catálogos que coincidan con tu búsqueda. Prueba con otro nombre o limpia el filtro.
                    </p>
                    <button
                        type="button"
                        class="cp-catalogs-empty__action"
                        wire:click="$set('search', '')"
                    >
                        Limpiar búsqueda
                    </button>
                @else
                    <h2 class="cp-catalogs-empty__title">Aún no hay catálogos</h2>
                    <p class="cp-catalogs-empty__description">
                        Cuando se creen catálogos en la plataforma aparecerán aquí listos para gestionar.
                    </p>
                @endif
            </div>
        @else
            <section
                class="cp-catalogs-grid"
                aria-label="Catálogos"
                wire:loading.class="cp-catalogs-grid--loading"
                wire:target="search"
            >
                @foreach ($catalogs as $catalog)
                    <article wire:key="catalog-card-{{ $catalog->getKey() }}" class="cp-catalog-card">
                        <header class="cp-catalog-card__header">
                            <div class="cp-catalog-card__identity">
                                <span class="cp-catalog-card__label">Nombre</span>
                                <h2 class="cp-catalog-card__title">{{ $catalog->name }}</h2>

                                @if ($isSuperAdmin && $catalog->company)
                                    <span class="cp-catalog-card__company" title="{{ $catalog->company->name }}">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 9 5 4h14l2 5"></path>
                                            <path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"></path>
                                            <path d="M5 12v8h14v-8"></path>
                                        </svg>
                                        <span class="cp-catalog-card__company-name">{{ $catalog->company->name }}</span>
                                    </span>
                                @endif
                            </div>
                        </header>

                        <dl class="cp-catalog-card__metrics">
                            <div class="cp-catalog-card__metric">
                                <dt class="cp-catalog-card__label">Por defecto</dt>
                                <dd class="cp-catalog-card__value">
                                    @if ($catalog->is_default)
                                        <span role="img" aria-label="Sí" title="Sí">
                                            <svg class="cp-catalog-card__status-icon cp-catalog-card__status-icon--yes" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm13.36-1.814a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    @else
                                        <span role="img" aria-label="No" title="No">
                                            <svg class="cp-catalog-card__status-icon cp-catalog-card__status-icon--no" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <circle cx="12" cy="12" r="9.25"></circle>
                                                <path d="m15 9-6 6"></path>
                                                <path d="m9 9 6 6"></path>
                                            </svg>
                                        </span>
                                    @endif
                                </dd>
                            </div>

                            <div class="cp-catalog-card__metric">
                                <dt class="cp-catalog-card__label">Publicado</dt>
                                <dd class="cp-catalog-card__value">
                                    @if ($catalog->is_active)
                                        <span role="img" aria-label="Sí" title="Sí">
                                            <svg class="cp-catalog-card__status-icon cp-catalog-card__status-icon--yes" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm13.36-1.814a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    @else
                                        <span role="img" aria-label="No" title="No">
                                            <svg class="cp-catalog-card__status-icon cp-catalog-card__status-icon--no" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <circle cx="12" cy="12" r="9.25"></circle>
                                                <path d="m15 9-6 6"></path>
                                                <path d="m9 9 6 6"></path>
                                            </svg>
                                        </span>
                                    @endif
                                </dd>
                            </div>

                            <div class="cp-catalog-card__metric">
                                <dt class="cp-catalog-card__label">Categorías</dt>
                                <dd class="cp-catalog-card__value">
                                    <span class="cp-catalog-card__pill">{{ $catalog->categories_count ?? 0 }}</span>
                                </dd>
                            </div>

                            <div class="cp-catalog-card__metric">
                                <dt class="cp-catalog-card__label">Productos</dt>
                                <dd class="cp-catalog-card__value">
                                    <span class="cp-catalog-card__pill">{{ $catalog->products_count ?? 0 }}</span>
                                </dd>
                            </div>
                        </dl>

                        @if (CatalogResource::canEdit($catalog))
                            <footer class="cp-catalog-card__footer">
                                <a
                                    href="{{ CatalogResource::getUrl('edit', ['record' => $catalog]) }}"
                                    class="cp-catalog-card__edit"
                                    aria-label="Editar {{ $catalog->name }}"
                                >
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z"></path>
                                    </svg>
                                    <span>Editar</span>
                                </a>
                            </footer>
                        @endif
                    </article>
                @endforeach
            </section>

            <x-infinite-scroll :has-more="$hasMore" />
        @endif
    </div>
</x-filament-panels::page>
