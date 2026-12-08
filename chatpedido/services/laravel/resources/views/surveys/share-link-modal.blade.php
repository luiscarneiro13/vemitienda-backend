@php
    $isActive = (bool) ($survey->public_enabled ?? false);
    $submittedAt = $survey->submitted_at ? $survey->submitted_at->format('d/m/Y H:i') : null;
    $inputId = 'cp-public-survey-url-' . ($survey->id ?? 'modal');
@endphp

<div
    x-data="{
        copied: false,
        copyTimer: null,
        copyLink() {
            const input = this.$refs.urlInput;
            const text = input ? input.value : '';
            if (!text) return;

            const confirmCopy = () => {
                this.copied = true;
                clearTimeout(this.copyTimer);
                this.copyTimer = setTimeout(() => {
                    this.copied = false;
                }, 2200);
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text)
                    .then(confirmCopy)
                    .catch(() => this.fallbackCopy(text, confirmCopy));
            } else {
                this.fallbackCopy(text, confirmCopy);
            }
        },
        fallbackCopy(text, onSuccess) {
            const prevFocus = document.activeElement;
            const temp = document.createElement('textarea');
            temp.value = text;
            temp.setAttribute('readonly', '');
            temp.style.cssText = 'position:fixed;top:0;left:0;opacity:0;pointer-events:none;';
            document.body.appendChild(temp);
            temp.select();
            temp.setSelectionRange(0, text.length);
            try {
                if (document.execCommand('copy')) {
                    onSuccess();
                }
            } catch (_) {
            } finally {
                temp.remove();
                if (prevFocus && typeof prevFocus.focus === 'function') {
                    prevFocus.focus({ preventScroll: true });
                }
            }
        }
    }"
    style="width: 100%; box-sizing: border-box; display: flex; flex-direction: column; gap: 16px;"
>
    {{-- Status badges --}}
    <div style="width: 100%; display: flex; flex-wrap: wrap; align-items: center; gap: 8px;">
        @if ($isActive)
            <span style="display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px; border-radius: 999px; font-size: 0.78rem; font-weight: 700; background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0;">
                <span style="width: 7px; height: 7px; border-radius: 50%; background: #10b981; display: inline-block;"></span>
                Activo
            </span>
        @else
            <span style="display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px; border-radius: 999px; font-size: 0.78rem; font-weight: 700; background: #fef2f2; color: #dc2626; border: 1px solid #fecaca;">
                <span style="width: 7px; height: 7px; border-radius: 50%; background: #dc2626; display: inline-block;"></span>
                Desactivado
            </span>
        @endif

        @if ($submittedAt)
            <span style="display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px; border-radius: 999px; font-size: 0.78rem; font-weight: 600; background: #f3effd; color: #4c269c; border: 1px solid #d9cef5;">
                Enviado por el cliente el {{ $submittedAt }}
            </span>
        @else
            <span style="display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px; border-radius: 999px; font-size: 0.78rem; font-weight: 600; background: #faf9fc; color: #665f74; border: 1px solid #e3deec;">
                Pendiente de envío por el cliente
            </span>
        @endif
    </div>

    {{-- Readonly URL + Copy button --}}
    <div style="width: 100%; display: flex; flex-direction: column; gap: 6px;">
        <label for="{{ $inputId }}" style="font-size: 0.82rem; font-weight: 600; color: #3f3852;">
            Enlace público del cuestionario
        </label>
        <div style="width: 100%; display: flex; flex-wrap: wrap; align-items: stretch; gap: 8px;">
            <input
                id="{{ $inputId }}"
                x-ref="urlInput"
                type="text"
                readonly
                value="{{ $publicUrl }}"
                x-on:click="$el.select()"
                style="flex: 1 1 240px; min-width: 0; box-sizing: border-box; padding: 10px 12px; border-radius: 10px; border: 1px solid #d3cbe2; background: #faf9fc; color: #1a162b; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 0.84rem; line-height: 1.4; outline: none;"
            >
            <button
                type="button"
                x-on:click="copyLink()"
                style="flex: 0 0 auto; display: inline-flex; align-items: center; justify-content: center; gap: 7px; padding: 10px 16px; min-height: 42px; border-radius: 10px; border: 1px solid #6135bc; background: #6135bc; color: #ffffff; font-size: 0.86rem; font-weight: 700; cursor: pointer; white-space: nowrap;"
            >
                <svg x-show="!copied" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="9" y="9" width="13" height="13" rx="2" ry="2"/>
                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                </svg>
                <svg x-show="copied" x-cloak width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
                <span x-show="!copied">Copiar enlace</span>
                <span x-show="copied" x-cloak>¡Copiado!</span>
            </button>
        </div>
        <span role="status" aria-live="polite" style="font-size: 0.78rem; color: #059669; min-height: 18px;">
            <span x-show="copied" x-cloak>Enlace copiado al portapapeles.</span>
        </span>
    </div>

    {{-- Action buttons --}}
    <div style="width: 100%; display: flex; flex-wrap: wrap; gap: 10px; padding-top: 4px; border-top: 1px solid #e3deec;">
        <a
            href="{{ $whatsappUrl }}"
            target="_blank"
            rel="noopener noreferrer"
            style="flex: 1 1 200px; box-sizing: border-box; display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 16px; min-height: 44px; border-radius: 10px; border: 1px solid #059669; background: #10b981; color: #ffffff; font-size: 0.88rem; font-weight: 700; text-decoration: none; cursor: pointer;"
        >
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
            </svg>
            Enviar por WhatsApp
        </a>

        <a
            href="{{ $publicUrl }}"
            target="_blank"
            rel="noopener noreferrer"
            style="flex: 1 1 180px; box-sizing: border-box; display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 16px; min-height: 44px; border-radius: 10px; border: 1px solid #d9cef5; background: #f3effd; color: #4c269c; font-size: 0.88rem; font-weight: 700; text-decoration: none; cursor: pointer;"
        >
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                <polyline points="15 3 21 3 21 9"/>
                <line x1="10" y1="14" x2="21" y2="3"/>
            </svg>
            Abrir vista cliente
        </a>
    </div>
</div>
