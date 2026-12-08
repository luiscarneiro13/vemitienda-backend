<div
    x-data="{
        copied: false,
        copyJson() {
            const text = this.$refs.jsonArea.value;
            const done = () => {
                this.copied = true;
                setTimeout(() => this.copied = false, 2200);
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(done).catch(() => this.fallbackCopy(text, done));
            } else {
                this.fallbackCopy(text, done);
            }
        },
        fallbackCopy(text, done) {
            this.$refs.jsonArea.select();
            try {
                document.execCommand('copy');
                done();
            } catch (e) {}
        }
    }"
    class="cp-quote-json-modal"
    style="width: 100%; display: flex; flex-direction: column; gap: 12px;"
>
    <div style="width: 100%; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px;">
        <p style="margin: 0; font-size: 0.875rem; color: #665f74;">
            Copia este JSON y pégalo en el chat para calcular presupuesto, módulos y duración.
        </p>
        <button
            type="button"
            x-on:click="copyJson()"
            class="fi-btn fi-size-md fi-color fi-color-primary fi-bg-color-600 hover:fi-bg-color-500 fi-text-color-50"
            style="padding: 8px 16px; cursor: pointer;"
        >
            <span x-show="!copied">Copiar JSON</span>
            <span x-show="copied" x-cloak>¡JSON copiado!</span>
        </button>
    </div>

    <textarea
        x-ref="jsonArea"
        readonly
        spellcheck="false"
        style="width: 100%; min-width: 100%; height: 62vh; min-height: 420px; box-sizing: border-box; padding: 14px 16px; border-radius: 12px; border: 1px solid #e3deec; background: #faf9fc; color: #1a162b; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 13px; line-height: 1.55; resize: vertical; white-space: pre; overflow: auto;"
    >{{ $json }}</textarea>
</div>
