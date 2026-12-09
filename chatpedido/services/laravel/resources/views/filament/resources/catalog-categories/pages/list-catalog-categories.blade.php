@php
    use App\Filament\Resources\CatalogCategories\CatalogCategoryResource;

    $searchTerm = trim((string) ($search ?? ''));
@endphp

<x-filament-panels::page class="cp-categories-page">
    <style>
        .cp-categories-page {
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
            --cp-cat-danger: #dc2626;
            --cp-cat-danger-hover-bg: rgba(220, 38, 38, 0.08);
            --cp-cat-shadow: 0 1px 2px rgba(17, 24, 39, 0.05);
            --cp-cat-shadow-hover: 0 4px 12px rgba(17, 24, 39, 0.08);
        }

        .dark .cp-categories-page {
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
            --cp-cat-danger: #f87171;
            --cp-cat-danger-hover-bg: rgba(248, 113, 113, 0.12);
            --cp-cat-shadow: 0 1px 2px rgba(0, 0, 0, 0.24);
            --cp-cat-shadow-hover: 0 6px 16px rgba(0, 0, 0, 0.34);
        }

        .cp-categories-wrapper {
            display: flex;
            flex-direction: column;
            gap: 16px;
            inline-size: 100%;
        }

        /* Barra de herramientas / búsqueda (3 cols en pantallas grandes sobre grid de 12) */
        .cp-categories-toolbar {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 16px;
            inline-size: 100%;
        }

        .cp-categories-search {
            position: relative;
            grid-column: span 12 / span 12;
            inline-size: 100%;
        }

        @media (min-width: 1024px) {
            .cp-categories-search {
                grid-column: span 3 / span 3;
            }
        }

        .cp-categories-search__icon {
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

        .cp-categories-search__input {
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

        .cp-categories-search__input::placeholder {
            color: var(--cp-cat-muted);
        }

        .cp-categories-search__input::-webkit-search-cancel-button {
            -webkit-appearance: none;
            appearance: none;
        }

        .cp-categories-search__input:focus {
            outline: none;
            border-color: var(--cp-cat-accent);
            box-shadow: 0 0 0 3px var(--cp-cat-accent-ring);
        }

        .cp-categories-search__clear {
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

        .cp-categories-search__clear:hover {
            background-color: var(--cp-cat-accent-hover-bg);
            color: var(--cp-cat-text);
        }

        .cp-categories-search__clear:focus-visible {
            outline: 2px solid var(--cp-cat-accent);
            outline-offset: 1px;
        }

        .cp-categories-search__clear svg {
            display: block;
            width: 16px;
            height: 16px;
        }

        /* Grilla responsiva de cards */
        .cp-categories-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
            transition: opacity 0.15s ease;
        }

        .cp-categories-grid--loading {
            opacity: 0.6;
        }

        @media (min-width: 640px) {
            .cp-categories-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 16px;
            }
        }

        @media (min-width: 1280px) {
            .cp-categories-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 16px;
            }
        }

        @media (min-width: 1536px) {
            .cp-categories-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 16px;
            }
        }

        /* Card individual */
        .cp-category-card {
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

        .cp-category-card:hover {
            border-color: var(--cp-cat-border-hover);
            box-shadow: var(--cp-cat-shadow-hover);
        }

        .cp-category-card__header {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            min-inline-size: 0;
        }

        .cp-category-card__badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background-color: var(--cp-cat-pill-bg);
            color: var(--cp-cat-muted);
            flex-shrink: 0;
            user-select: none;
        }

        .cp-category-card__emoji {
            font-size: 20px;
            line-height: 1;
        }

        .cp-category-card__badge svg {
            display: block;
            width: 20px;
            height: 20px;
        }

        .cp-category-card__identity {
            display: flex;
            flex-direction: column;
            gap: 4px;
            min-inline-size: 0;
            flex: 1 1 auto;
        }

        .cp-category-card__label {
            margin: 0;
            font-size: 11px;
            font-weight: 500;
            line-height: 1.3;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--cp-cat-muted);
        }

        .cp-category-card__title {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.4;
            color: var(--cp-cat-text);
            overflow-wrap: anywhere;
        }

        .cp-category-card__company {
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

        .cp-category-card__company-name {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .cp-category-card__company svg {
            display: block;
            width: 12px;
            height: 12px;
            flex-shrink: 0;
        }

        /* Atributos en grilla de 3 columnas */
        .cp-category-card__metrics {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin: 0;
            margin-block-start: auto;
            padding-block-start: 12px;
            border-top: 1px solid var(--cp-cat-border);
        }

        .cp-category-card__metric {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 6px;
            min-inline-size: 0;
        }

        .cp-category-card__value {
            margin: 0;
            display: inline-flex;
            align-items: center;
        }

        .cp-category-card__pill {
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

        .cp-category-card__status-icon {
            display: block;
            width: 20px;
            height: 20px;
        }

        .cp-category-card__status-icon--yes {
            color: var(--cp-cat-positive);
        }

        .cp-category-card__status-icon--no {
            color: var(--cp-cat-danger);
        }

        /* Pie de acciones */
        .cp-category-card__footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            padding-block-start: 12px;
            border-top: 1px solid var(--cp-cat-border);
        }

        .cp-category-card__action {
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

        .cp-category-card__action svg {
            display: block;
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .cp-category-card__action--edit {
            color: var(--cp-cat-accent);
        }

        .cp-category-card__action--edit:hover {
            background-color: var(--cp-cat-accent-hover-bg);
        }

        .cp-category-card__action--edit:focus-visible {
            outline: 2px solid var(--cp-cat-accent);
            outline-offset: 2px;
        }

        .cp-category-card__action--delete {
            color: var(--cp-cat-danger);
        }

        .cp-category-card__action--delete:hover {
            background-color: var(--cp-cat-danger-hover-bg);
        }

        .cp-category-card__action--delete:focus-visible {
            outline: 2px solid var(--cp-cat-danger);
            outline-offset: 2px;
        }

        /* Estado vacío */
        .cp-categories-empty {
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

        .cp-categories-empty__icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            border-radius: 9999px;
            background-color: var(--cp-cat-pill-bg);
            color: var(--cp-cat-muted);
        }

        .cp-categories-empty__icon svg {
            display: block;
            width: 24px;
            height: 24px;
        }

        .cp-categories-empty__title {
            margin: 0;
            font-size: 15px;
            font-weight: 600;
            color: var(--cp-cat-text);
        }

        .cp-categories-empty__description {
            margin: 0;
            max-inline-size: 380px;
            font-size: 13px;
            line-height: 1.5;
            color: var(--cp-cat-muted);
        }

        .cp-categories-empty__action {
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

        .cp-categories-empty__action:hover {
            background-color: var(--cp-cat-accent-hover-bg);
        }

        .cp-categories-empty__action:focus-visible {
            outline: 2px solid var(--cp-cat-accent);
            outline-offset: 2px;
        }

        @media (prefers-reduced-motion: reduce) {
            .cp-categories-search__input,
            .cp-categories-search__clear,
            .cp-categories-grid,
            .cp-category-card,
            .cp-category-card__action,
            .cp-categories-empty__action {
                transition: none;
            }
        }
    </style>

    <div class="cp-categories-wrapper">
        <div class="cp-categories-toolbar">
            <div class="cp-categories-search">
                <svg class="cp-categories-search__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m20 20-3.5-3.5"></path>
                </svg>

                <input
                    type="search"
                    class="cp-categories-search__input"
                    placeholder="Buscar"
                    aria-label="Buscar categorías"
                    autocomplete="off"
                    wire:model.live.debounce.300ms="search"
                >

                @if ($searchTerm !== '')
                    <button
                        type="button"
                        class="cp-categories-search__clear"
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

        @if ($categories->isEmpty())
            <div class="cp-categories-empty" role="status">
                <div class="cp-categories-empty__icon" aria-hidden="true">
                    @if ($searchTerm !== '')
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m20 20-3.5-3.5"></path>
                            <path d="M8.5 11h5"></path>
                        </svg>
                    @else
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"></path>
                            <circle cx="7.5" cy="7.5" r=".5" fill="currentColor"></circle>
                        </svg>
                    @endif
                </div>

                @if ($searchTerm !== '')
                    <h2 class="cp-categories-empty__title">Sin resultados para «{{ $searchTerm }}»</h2>
                    <p class="cp-categories-empty__description">
                        No encontramos categorías que coincidan con tu búsqueda. Prueba con otro nombre o limpia el filtro.
                    </p>
                    <button
                        type="button"
                        class="cp-categories-empty__action"
                        wire:click="$set('search', '')"
                    >
                        Limpiar búsqueda
                    </button>
                @else
                    <h2 class="cp-categories-empty__title">Aún no hay categorías</h2>
                    <p class="cp-categories-empty__description">
                        Cuando se creen categorías en el catálogo aparecerán aquí listas para organizar tus productos.
                    </p>
                @endif
            </div>
        @else
            <section
                class="cp-categories-grid"
                aria-label="Categorías"
                wire:loading.class="cp-categories-grid--loading"
                wire:target="search"
            >
                @foreach ($categories as $category)
                    @php
                        $productsCount = (int) ($category->products_count ?? 0);
                        $canEdit = CatalogCategoryResource::canEdit($category);
                        $canDelete = CatalogCategoryResource::canDelete($category) && $productsCount === 0;
                    @endphp

                    <article wire:key="category-card-{{ $category->getKey() }}" class="cp-category-card">
                        <header class="cp-category-card__header">
                            <div class="cp-category-card__badge" aria-hidden="true">
                                @if (filled($category->icon))
                                    <span class="cp-category-card__emoji">{{ $category->icon }}</span>
                                @else
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"></path>
                                        <circle cx="7.5" cy="7.5" r=".5" fill="currentColor"></circle>
                                    </svg>
                                @endif
                            </div>

                            <div class="cp-category-card__identity">
                                <span class="cp-category-card__label">Nombre</span>
                                <h2 class="cp-category-card__title">{{ $category->name }}</h2>

                                @if ($isSuperAdmin && $category->catalog?->company)
                                    <span class="cp-category-card__company" title="{{ $category->catalog->company->name }}">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 9 5 4h14l2 5"></path>
                                            <path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"></path>
                                            <path d="M5 12v8h14v-8"></path>
                                        </svg>
                                        <span class="cp-category-card__company-name">{{ $category->catalog->company->name }}</span>
                                    </span>
                                @endif
                            </div>
                        </header>

                        <dl class="cp-category-card__metrics">
                            <div class="cp-category-card__metric">
                                <dt class="cp-category-card__label">Productos</dt>
                                <dd class="cp-category-card__value">
                                    <span class="cp-category-card__pill">{{ $productsCount }}</span>
                                </dd>
                            </div>

                            <div class="cp-category-card__metric">
                                <dt class="cp-category-card__label">Visible</dt>
                                <dd class="cp-category-card__value">
                                    @if ($category->is_active)
                                        <span role="img" aria-label="Sí" title="Sí">
                                            <svg class="cp-category-card__status-icon cp-category-card__status-icon--yes" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm13.36-1.814a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    @else
                                        <span role="img" aria-label="No" title="No">
                                            <svg class="cp-category-card__status-icon cp-category-card__status-icon--no" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <circle cx="12" cy="12" r="9.25"></circle>
                                                <path d="m15 9-6 6"></path>
                                                <path d="m9 9 6 6"></path>
                                            </svg>
                                        </span>
                                    @endif
                                </dd>
                            </div>

                            <div class="cp-category-card__metric">
                                <dt class="cp-category-card__label">Orden</dt>
                                <dd class="cp-category-card__value">
                                    <span class="cp-category-card__pill">{{ $category->sort_order ?? 0 }}</span>
                                </dd>
                            </div>
                        </dl>

                        @if ($canEdit || $canDelete)
                            <footer class="cp-category-card__footer">
                                @if ($canEdit)
                                    <a
                                        href="{{ CatalogCategoryResource::getUrl('edit', ['record' => $category]) }}"
                                        class="cp-category-card__action cp-category-card__action--edit"
                                        aria-label="Editar {{ $category->name }}"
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
                                        class="cp-category-card__action cp-category-card__action--delete"
                                        wire:click="mountAction('deleteCategory', { record: '{{ $category->getKey() }}', name: @js($category->name) })"
                                        aria-label="Borrar {{ $category->name }}"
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
