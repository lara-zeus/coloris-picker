@php
    $statePath = $getStatePath();
    $fieldId = $getId();
    $instanceSelector = '[data-coloris-id="' . $fieldId . '"]';
    $globalConfig = $getGlobalColorisConfig();
    $instanceConfig = $getColorisConfig();
    $onChangeCallback = $getOnChangeCallback();
    $isInline = $isInline();
@endphp

<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field"
>
    <div
        x-data="{
            state: $wire.{{ $applyStateBindingModifiers("\$entangle('{$statePath}')") }},
            baseSwatches: @js($getSwatches()),
            trackRecent: @js($hasRecentColors()),
            maxRecent: @js($getMaxRecentColors()),
            storageKey: @js($getRecentColorsStorageKey()),
            instanceSelector: @js($instanceSelector),
            globalConfig: @js($globalConfig),
            instanceConfig: @js($instanceConfig),
            onChangeCallback: @js($onChangeCallback),
            isInline: @js($isInline),
            lastSyncedState: null,

            getRecentColors() {
                if (!this.trackRecent || this.maxRecent <= 0) {
                    return [];
                }

                try {
                    const parsed = JSON.parse(localStorage.getItem(this.storageKey) || '[]');

                    return Array.isArray(parsed)
                        ? parsed.filter((item) => typeof item === 'string' && item.trim() !== '')
                        : [];
                } catch {
                    return [];
                }
            },

            saveRecentColor(color) {
                if (!this.trackRecent || this.maxRecent <= 0 || typeof color !== 'string') {
                    return;
                }

                const trimmed = color.trim();

                if (!trimmed) {
                    return;
                }

                const normalized = trimmed.toLowerCase();
                const isPreset = this.baseSwatches.some(
                    (swatch) => typeof swatch === 'string' && swatch.trim().toLowerCase() === normalized,
                );

                if (isPreset) {
                    return;
                }

                let recent = this.getRecentColors().filter(
                    (item) => item.trim().toLowerCase() !== normalized,
                );
                recent.unshift(trimmed);
                recent = recent.slice(0, this.maxRecent);

                try {
                    localStorage.setItem(this.storageKey, JSON.stringify(recent));
                } catch {
                    // Ignore storage quota or private-browsing errors.
                }

                this.syncInstance();
            },

            mergedSwatches() {
                return [...this.baseSwatches, ...this.getRecentColors()];
            },

            initGlobalColoris() {
                if (window.__zeusColorisInitialized) {
                    return;
                }

                const config = { ...this.globalConfig };

                if (typeof config.rtl === 'undefined') {
                    config.rtl = document.documentElement.dir === 'rtl';
                }

                Coloris.init();
                Coloris(config);
                window.__zeusColorisInitialized = true;
            },

            syncInstance() {
                if (typeof Coloris === 'undefined') {
                    return;
                }

                const options = {
                    ...this.instanceConfig,
                    swatches: this.mergedSwatches(),
                    onChange: (color, inputEl) => {
                        this.lastSyncedState = color;
                        this.state = color;

                        if (this.onChangeCallback) {
                            try {
                                const fn = new Function('color', 'inputEl', this.onChangeCallback);
                                fn(color, inputEl);
                            } catch (error) {
                                console.error('ColorisPicker onChange callback error:', error);
                            }
                        }
                    },
                };

                Coloris.setInstance(this.instanceSelector, options);
            },

            syncInputPreview() {
                if (!this.$refs.input) {
                    return;
                }

                this.$nextTick(() => {
                    this.$refs.input.dispatchEvent(new Event('input', { bubbles: true }));
                });
            },

            initPicker() {
                if (typeof Coloris === 'undefined') {
                    setTimeout(() => this.initPicker(), 50);

                    return;
                }

                this.initGlobalColoris();
                this.syncInstance();
                this.lastSyncedState = this.state;

                this.$watch('state', (value) => {
                    if (value === this.lastSyncedState) {
                        return;
                    }

                    this.lastSyncedState = value;
                    this.syncInputPreview();
                });

                this.syncInputPreview();
            },
        }"
        x-load-css="[@js($getCssAssetUrl())]"
        x-load-js="[@js($getJsAssetUrl())]"
        x-init="initPicker()"
        @coloris:close.window="if ($event.detail?.el === $refs.input) saveRecentColor(state)"
        wire:ignore
        {{
            $attributes
                ->merge($getExtraAlpineAttributes(), escape: false)
                ->class(['fi-coloris-wrapper'])
        }}
    >
        @if ($isInline)
            <div data-coloris-inline>
                <input
                    x-ref="input"
                    type="text"
                    data-coloris
                    data-coloris-id="{{ $fieldId }}"
                    x-model="state"
                    @disabled($isDisabled())
                    placeholder="{{ $getPlaceholder() ?? $getDefaultColor() }}"
                    {{
                        $attributes
                            ->merge($getExtraInputAttributes(), escape: false)
                            ->class(['fi-input sr-only'])
                    }}
                />
            </div>
        @else
            <x-filament::input.wrapper
                :disabled="$isDisabled()"
                :valid="! $errors->has($statePath)"
            >
                <input
                    x-ref="input"
                    type="text"
                    data-coloris
                    data-coloris-id="{{ $fieldId }}"
                    x-model="state"
                    @disabled($isDisabled())
                    placeholder="{{ $getPlaceholder() ?? $getDefaultColor() }}"
                    {{
                        $attributes
                            ->merge($getExtraInputAttributes(), escape: false)
                            ->class([
                                'fi-input block w-full border-none bg-transparent py-1.5 text-base text-gray-950 outline-none transition duration-75 placeholder:text-gray-400 focus:ring-0 disabled:text-gray-500 dark:text-white dark:placeholder:text-gray-500 sm:text-sm sm:leading-6',
                            ])
                    }}
                />
            </x-filament::input.wrapper>
        @endif
    </div>

    @once
        <style>
            .fi-coloris-wrapper .clr-field {
                display: flex;
                align-items: center;
                width: 100%;
            }

            .fi-coloris-wrapper .clr-field button {
                width: 1.35rem;
                height: 1.35rem;
                inset-inline-end: 0.65rem;
                inset-inline-start: auto;
                border-radius: 0.375rem;
                border: 1px solid rgba(156, 163, 175, 0.4);
            }

            .fi-coloris-wrapper .clr-field input {
                padding-inline-start: 0.75rem;
                padding-inline-end: 2.5rem;
            }
        </style>
    @endonce
</x-dynamic-component>
