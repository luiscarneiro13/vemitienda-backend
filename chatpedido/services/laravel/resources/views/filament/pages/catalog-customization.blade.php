<x-filament-panels::page class="catalog-customization-page">
    <style>
        .catalog-customization-page {
            display: flex;
            flex-direction: column;
        }

        .catalog-customization-form .fi-grid {
            gap: 24px !important;
            align-items: stretch !important;
        }

        .catalog-customization-form .fi-grid-col {
            display: flex !important;
            flex-direction: column !important;
        }

        .catalog-customization-form section.fi-section {
            flex: 1 1 auto !important;
            height: 100% !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
            border-radius: 12px !important;
            border: 1px solid #e5e7eb !important;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05) !important;
            background: #ffffff !important;
            overflow: hidden !important;
            margin-bottom: 0 !important;
        }

        .dark .catalog-customization-form section.fi-section {
            border-color: #27272a !important;
            background: #18181b !important;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.25) !important;
        }

        /* Encabezado sin bordes divisorios hacia el contenido */
        .catalog-customization-form .fi-section-header {
            padding: 22px 24px 8px !important;
            border-bottom: none !important;
            margin-bottom: 0 !important;
        }

        .dark .catalog-customization-form .fi-section-header {
            border-bottom: none !important;
        }

        /* Eliminar la línea divisoria (border-top / hr) entre header y controles */
        .catalog-customization-form .fi-section-content-ctn {
            border-top: none !important;
        }

        .dark .catalog-customization-form .fi-section-content-ctn {
            border-top: none !important;
        }

        .catalog-customization-form hr,
        .catalog-customization-form .fi-section-content-ctn > hr,
        .catalog-customization-form .fi-section-header + hr {
            display: none !important;
        }

        .catalog-customization-form .fi-section-content {
            padding: 8px 24px 24px !important;
        }

        /* Barra de acciones al final */
        .catalog-customization-actions {
            margin-top: 36px;
            padding-top: 24px;
            border-top: 1px solid #e3deec;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
        }

        .dark .catalog-customization-actions {
            border-top-color: #2e293d;
        }

        /* Vista móvil: una tarjeta debajo de la otra */
        @media (max-width: 767px) {
            .catalog-customization-form .fi-grid {
                grid-template-columns: minmax(0, 1fr) !important;
                gap: 16px !important;
            }

            .catalog-customization-form .fi-grid-col {
                grid-column: 1 / -1 !important;
            }

            .catalog-customization-actions {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>

    {{-- Formulario de Configuraciones de Diseño --}}
    <div class="catalog-customization-form">
        <form wire:submit="save">
            {{ $this->form }}

            <div class="catalog-customization-actions">
                <x-filament::button type="submit" size="lg">
                    Guardar cambios
                </x-filament::button>

                @if ($previewUrl)
                    <x-filament::button tag="a" :href="$previewUrl" target="_blank" color="gray" icon="heroicon-o-arrow-top-right-on-square" size="lg">
                        Ver catálogo público en vivo
                    </x-filament::button>
                @endif
            </div>
        </form>
    </div>
</x-filament-panels::page>
