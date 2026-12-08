@props([
    'hasMore' => false,
    'action' => 'loadMore',
    'loadingText' => 'Cargando más...',
    'endText' => '',
    'rootMargin' => '240px',
])

@once
    <style>
        .cp-infinite-scroll {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin-block-start: 20px;
        }

        .cp-infinite-scroll__sentinel {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-block-size: 48px;
            padding-block: 8px;
        }

        .cp-infinite-scroll__loader {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: #6b7280;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.4;
        }

        .dark .cp-infinite-scroll__loader {
            color: #9ca3af;
        }

        .cp-infinite-scroll__spinner {
            display: block;
            width: 18px;
            height: 18px;
            color: #7c3aed;
            animation: cp-infinite-scroll-spin 0.75s linear infinite;
            flex-shrink: 0;
        }

        .dark .cp-infinite-scroll__spinner {
            color: #a78bfa;
        }

        .cp-infinite-scroll__button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            background-color: #ffffff;
            color: #374151;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.4;
            cursor: pointer;
            box-shadow: 0 1px 2px rgba(17, 24, 39, 0.05);
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .cp-infinite-scroll__button:hover {
            background-color: #f9fafb;
            border-color: #d1d5db;
            color: #111827;
        }

        .cp-infinite-scroll__button:focus-visible {
            outline: 2px solid #7c3aed;
            outline-offset: 2px;
        }

        .dark .cp-infinite-scroll__button {
            border-color: #2e293d;
            background-color: #242034;
            color: #e5e7eb;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        .dark .cp-infinite-scroll__button:hover {
            background-color: #2d2840;
            border-color: #3e3752;
            color: #f9fafb;
        }

        .dark .cp-infinite-scroll__button:focus-visible {
            outline-color: #a78bfa;
        }

        .cp-infinite-scroll__end {
            margin: 0;
            padding-block: 8px;
            font-size: 13px;
            color: #9ca3af;
            text-align: center;
        }

        .dark .cp-infinite-scroll__end {
            color: #6b7280;
        }

        @keyframes cp-infinite-scroll-spin {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .cp-infinite-scroll__spinner {
                animation-duration: 1.5s;
            }
            .cp-infinite-scroll__button {
                transition: none;
            }
        }
    </style>
@endonce

<div {{ $attributes->merge(['class' => 'cp-infinite-scroll']) }}>
    @if ($hasMore)
        <div
            wire:key="cp-infinite-scroll-sentinel-{{ $action }}"
            class="cp-infinite-scroll__sentinel"
            data-action="{{ $action }}"
            data-root-margin="{{ $rootMargin }}"
            x-data="{
                loading: false,
                active: true,
                observer: null,
                action: 'loadMore',
                rootMargin: '240px',
                marginPx: 240,
                init() {
                    this.action = this.$el.dataset.action || 'loadMore';
                    this.rootMargin = this.$el.dataset.rootMargin || '240px';
                    const parsed = parseInt(this.rootMargin, 10);
                    this.marginPx = Number.isFinite(parsed) ? parsed : 240;

                    if (typeof IntersectionObserver !== 'undefined') {
                        this.observer = new IntersectionObserver(
                            (entries) => {
                                if (entries.some((entry) => entry.isIntersecting)) {
                                    this.trigger();
                                }
                            },
                            { rootMargin: this.rootMargin }
                        );
                        this.observer.observe(this.$el);
                    }
                },
                isInViewport() {
                    if (!this.$el || !this.$el.isConnected) {
                        return false;
                    }
                    const rect = this.$el.getBoundingClientRect();
                    const vh = window.innerHeight || document.documentElement.clientHeight;
                    return rect.top <= vh + this.marginPx && rect.bottom >= -this.marginPx;
                },
                trigger() {
                    if (this.loading || !this.active) {
                        return;
                    }
                    this.loading = true;
                    Promise.resolve(this.$wire.call(this.action))
                        .catch(() => {})
                        .finally(() => {
                            this.loading = false;
                            this.$nextTick(() => {
                                if (this.active && this.isInViewport()) {
                                    this.trigger();
                                }
                            });
                        });
                },
                destroy() {
                    this.active = false;
                    if (this.observer) {
                        this.observer.disconnect();
                        this.observer = null;
                    }
                },
            }"
        >
            <div
                class="cp-infinite-scroll__loader"
                role="status"
                aria-live="polite"
                x-show="loading"
                style="display: none;"
            >
                <svg class="cp-infinite-scroll__spinner" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity="0.22" stroke-width="2.5"></circle>
                    <path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"></path>
                </svg>
                <span>{{ $loadingText }}</span>
            </div>

            <button
                type="button"
                class="cp-infinite-scroll__button"
                x-show="!loading"
                @click="trigger()"
            >
                <span>Cargar más</span>
            </button>
        </div>
    @elseif ($endText !== '')
        <p class="cp-infinite-scroll__end">{{ $endText }}</p>
    @endif
</div>
