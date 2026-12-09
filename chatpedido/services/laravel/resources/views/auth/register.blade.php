<x-guest-layout>
    @if (session('store_registered_notice'))
        <div role="status" class="mb-6 rounded-xl border border-[#10b981]/30 bg-[#ecfdf5] p-4 text-[#065f46]">
            <div class="flex items-start gap-3">
                <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#10b981] text-xs font-bold text-white">✓</span>
                <div class="space-y-1 text-sm">
                    <p class="font-bold text-[#1a162b]">
                        {{ session('registered_store_name') ? session('registered_store_name') . ' — ' : '' }}Solicitud recibida
                    </p>
                    <p>{{ session('store_registered_notice') }}</p>
                </div>
            </div>
            <div class="mt-4 flex justify-end">
                <a href="{{ route('home') }}" class="inline-flex items-center rounded-lg bg-[#6135bc] px-4 py-2 text-xs font-semibold text-white hover:bg-[#4c269c] transition-colors">
                    Volver al inicio
                </a>
            </div>
        </div>
    @endif

    @php
        $initialType = old('account_type', request('type') === 'store' ? 'store' : 'user');
    @endphp

    <form method="POST" action="{{ route('register') }}" id="register-form">
        @csrf

        <!-- Tipo de cuenta -->
        <div class="mb-5">
            <x-input-label value="Tipo de cuenta" />
            <div class="mt-2 grid grid-cols-2 gap-2 rounded-xl bg-[#eee8fb] p-1">
                <label class="cursor-pointer">
                    <input type="radio" name="account_type" value="user" class="peer sr-only" @checked($initialType === 'user')>
                    <span class="flex items-center justify-center rounded-lg py-2.5 text-sm font-semibold text-[#665f74] transition-all peer-checked:bg-white peer-checked:text-[#6135bc] peer-checked:shadow-sm">
                        Usuario normal
                    </span>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="account_type" value="store" class="peer sr-only" @checked($initialType === 'store')>
                    <span class="flex items-center justify-center rounded-lg py-2.5 text-sm font-semibold text-[#665f74] transition-all peer-checked:bg-white peer-checked:text-[#6135bc] peer-checked:shadow-sm">
                        Registrar tienda
                    </span>
                </label>
            </div>
            <x-input-error :messages="$errors->get('account_type')" class="mt-2" />
        </div>

        <!-- Nombre completo -->
        <div>
            <x-input-label for="name" value="Nombre completo" />
            <x-text-input id="name" class="block mt-1.5 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Correo electrónico -->
        <div class="mt-4">
            <x-input-label for="email" value="Correo electrónico" />
            <x-text-input id="email" class="block mt-1.5 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Campos exclusivos para Tienda -->
        <div id="store-fields" class="mt-4 space-y-4 rounded-xl border border-[#e3deec] bg-[#faf9fc] p-4 {{ $initialType === 'store' ? '' : 'hidden' }}">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#6135bc]">Datos de tu tienda</p>

            <div>
                <x-input-label for="store_name" value="Nombre de la tienda" />
                <x-text-input id="store_name" class="block mt-1.5 w-full" type="text" name="store_name" :value="old('store_name')" placeholder="Ej. Donatello's Pizza" />
                <x-input-error :messages="$errors->get('store_name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="whatsapp_number" value="WhatsApp de pedidos" />
                <x-text-input id="whatsapp_number" class="block mt-1.5 w-full" type="tel" name="whatsapp_number" :value="old('whatsapp_number')" placeholder="Ej. +584121234567" />
                <x-input-error :messages="$errors->get('whatsapp_number')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="store_category" value="Categoría (opcional)" />
                <x-text-input id="store_category" class="block mt-1.5 w-full" type="text" name="store_category" :value="old('store_category')" placeholder="Ej. Pizzería, Comida rápida, Postres" />
                <x-input-error :messages="$errors->get('store_category')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="store_description" value="Descripción breve (opcional)" />
                <textarea id="store_description" name="store_description" rows="2" class="block mt-1.5 w-full rounded-[10px] border-[#c5bed2] text-sm text-[#1a162b] focus:border-[#6135bc] focus:ring-[#6135bc]" placeholder="Cuéntales a tus clientes qué ofreces">{{ old('store_description') }}</textarea>
                <x-input-error :messages="$errors->get('store_description')" class="mt-2" />
            </div>

            <p class="text-xs text-[#665f74]">
                Las cuentas de tienda pasan por una verificación manual y aprobación de nuestro equipo antes de publicarse.
            </p>
        </div>

        <!-- Contraseña -->
        <div class="mt-4">
            <x-input-label for="password" value="Contraseña" />
            <x-text-input id="password" class="block mt-1.5 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirmar contraseña -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Confirmar contraseña" />
            <x-text-input id="password_confirmation" class="block mt-1.5 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end gap-3 mt-6">
            <a class="inline-flex items-center min-h-[44px] px-2 underline text-sm font-medium text-[#665f74] hover:text-[#6135bc] rounded-[8px] focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-[#6135bc] transition-colors" href="{{ route('login') }}">
                ¿Ya tienes cuenta?
            </a>

            <x-primary-button>
                Crear cuenta
            </x-primary-button>
        </div>
    </form>

    <script>
        (function () {
            const radios = document.querySelectorAll('input[name="account_type"]');
            const storeFields = document.getElementById('store-fields');
            const storeName = document.getElementById('store_name');
            const whatsapp = document.getElementById('whatsapp_number');

            function syncStoreFields() {
                const selected = document.querySelector('input[name="account_type"]:checked');
                const isStore = selected && selected.value === 'store';
                storeFields.classList.toggle('hidden', !isStore);
                storeName.required = isStore;
                whatsapp.required = isStore;
            }

            radios.forEach((radio) => radio.addEventListener('change', syncStoreFields));
            syncStoreFields();
        })();
    </script>
</x-guest-layout>
