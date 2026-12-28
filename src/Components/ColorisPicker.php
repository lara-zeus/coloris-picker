<?php

namespace LaraZeus\ColorisPicker\Components;

use Closure;
use Filament\Forms\Components\Field;

class ColorisPicker extends Field
{
    protected string $view = 'zeus-coloris-picker::components.coloris-picker';

    protected string | Closure | null $parent = null;

    protected string | Closure | null $theme = null;

    protected string | Closure | null $themeMode = null;

    protected int | Closure | null $margin = null;

    protected string | Closure | null $format = null;

    protected bool | Closure | null $formatToggle = null;

    protected bool | Closure | null $alpha = null;

    protected array | Closure | null $swatches = null;

    protected bool | Closure | null $swatchesOnly = null;

    protected bool | Closure | null $clearButton = null;

    protected string | Closure | null $clearLabel = null;

    protected bool | Closure | null $closeButton = null;

    protected string | Closure | null $closeLabel = null;

    protected bool | Closure | null $focusInput = null;

    protected bool | Closure | null $selectInput = null;

    protected bool | Closure | null $wrap = null;

    protected bool | Closure | null $rtl = null;

    protected bool | Closure | null $inline = null;

    protected string | Closure | null $defaultColor = null;

    protected array | Closure | null $a11y = null;

    protected string | Closure | null $onChangeCallback = null;

    protected bool | Closure | null $hasRecentColors = null;

    protected int | Closure | null $maxRecentColors = null;

    protected string | Closure | null $recentColorsStorageKey = null;

    public function parent(string | Closure | null $selector): static
    {
        $this->parent = $selector;

        return $this;
    }

    public function theme(string | Closure $theme): static
    {
        $this->theme = $theme;

        return $this;
    }

    public function defaultTheme(): static
    {
        return $this->theme('default');
    }

    public function large(): static
    {
        return $this->theme('large');
    }

    public function polaroid(): static
    {
        return $this->theme('polaroid');
    }

    public function pill(): static
    {
        return $this->theme('pill');
    }

    public function themeMode(string | Closure $mode): static
    {
        $this->themeMode = $mode;

        return $this;
    }

    public function light(): static
    {
        return $this->themeMode('light');
    }

    public function dark(): static
    {
        return $this->themeMode('dark');
    }

    public function autoTheme(): static
    {
        return $this->themeMode('auto');
    }

    public function margin(int | Closure $margin): static
    {
        $this->margin = $margin;

        return $this;
    }

    public function format(string | Closure $format): static
    {
        $this->format = $format;

        return $this;
    }

    public function hex(): static
    {
        return $this->format('hex');
    }

    public function rgb(): static
    {
        return $this->format('rgb');
    }

    public function hsl(): static
    {
        return $this->format('hsl');
    }

    public function autoFormat(): static
    {
        return $this->format('auto');
    }

    public function formatToggle(bool | Closure $condition = true): static
    {
        $this->formatToggle = $condition;

        return $this;
    }

    public function alpha(bool | Closure $condition = true): static
    {
        $this->alpha = $condition;

        return $this;
    }

    public function swatches(array | Closure $swatches): static
    {
        $this->swatches = $swatches;

        return $this;
    }

    public function swatchesOnly(bool | Closure $condition = true): static
    {
        $this->swatchesOnly = $condition;

        return $this;
    }

    public function clearButton(bool | Closure $condition = true): static
    {
        $this->clearButton = $condition;

        return $this;
    }

    public function clearLabel(string | Closure | null $label): static
    {
        $this->clearLabel = $label;

        return $this;
    }

    public function closeButton(bool | Closure $condition = true): static
    {
        $this->closeButton = $condition;

        return $this;
    }

    public function closeLabel(string | Closure | null $label): static
    {
        $this->closeLabel = $label;

        return $this;
    }

    public function focusInput(bool | Closure $condition = true): static
    {
        $this->focusInput = $condition;

        return $this;
    }

    public function selectInput(bool | Closure $condition = true): static
    {
        $this->selectInput = $condition;

        return $this;
    }

    public function wrap(bool | Closure $condition = true): static
    {
        $this->wrap = $condition;

        return $this;
    }

    public function rtl(bool | Closure | null $condition = true): static
    {
        $this->rtl = $condition;

        return $this;
    }

    public function inline(bool | Closure $condition = true): static
    {
        $this->inline = $condition;

        return $this;
    }

    public function defaultColor(string | Closure $color): static
    {
        $this->defaultColor = $color;

        return $this;
    }

    public function a11y(array | Closure $labels): static
    {
        $this->a11y = $labels;

        return $this;
    }

    public function onChange(string | Closure | null $callback): static
    {
        $this->onChangeCallback = $callback;

        return $this;
    }

    public function recentColors(bool | Closure $condition = true): static
    {
        $this->hasRecentColors = $condition;

        return $this;
    }

    public function maxRecentColors(int | Closure $max): static
    {
        $this->maxRecentColors = $max;

        return $this;
    }

    public function recentColorsStorageKey(string | Closure $key): static
    {
        $this->recentColorsStorageKey = $key;

        return $this;
    }

    public function getParent(): ?string
    {
        $parent = $this->evaluate($this->parent);

        return is_string($parent) ? $parent : null;
    }

    public function getTheme(): string
    {
        return (string) ($this->evaluate($this->theme) ?? config('zeus-coloris-picker.defaults.theme', 'pill'));
    }

    public function getThemeMode(): string
    {
        return (string) ($this->evaluate($this->themeMode) ?? config('zeus-coloris-picker.defaults.theme_mode', 'auto'));
    }

    public function getMargin(): int
    {
        return (int) ($this->evaluate($this->margin) ?? config('zeus-coloris-picker.defaults.margin', 2));
    }

    public function getFormat(): string
    {
        return (string) ($this->evaluate($this->format) ?? config('zeus-coloris-picker.defaults.format', 'hex'));
    }

    public function hasFormatToggle(): bool
    {
        return (bool) ($this->evaluate($this->formatToggle) ?? config('zeus-coloris-picker.defaults.format_toggle', false));
    }

    public function hasAlpha(): bool
    {
        return (bool) ($this->evaluate($this->alpha) ?? config('zeus-coloris-picker.defaults.alpha', false));
    }

    public function getSwatches(): array
    {
        $swatches = $this->evaluate($this->swatches);

        if (is_array($swatches)) {
            return array_values($swatches);
        }

        return array_values((array) config('zeus-coloris-picker.defaults.swatches', []));
    }

    public function isSwatchesOnly(): bool
    {
        return (bool) ($this->evaluate($this->swatchesOnly) ?? config('zeus-coloris-picker.defaults.swatches_only', false));
    }

    public function hasClearButton(): bool
    {
        $clearButton = $this->evaluate($this->clearButton);

        if ($clearButton !== null) {
            return (bool) $clearButton;
        }

        return ! $this->isRequired();
    }

    public function getClearLabel(): string
    {
        return (string) ($this->evaluate($this->clearLabel) ?? __('zeus-coloris-picker::coloris-picker.buttons.clear'));
    }

    public function hasCloseButton(): bool
    {
        return (bool) ($this->evaluate($this->closeButton) ?? config('zeus-coloris-picker.defaults.close_button', false));
    }

    public function getCloseLabel(): string
    {
        return (string) ($this->evaluate($this->closeLabel) ?? __('zeus-coloris-picker::coloris-picker.buttons.close'));
    }

    public function shouldFocusInput(): bool
    {
        return (bool) ($this->evaluate($this->focusInput) ?? config('zeus-coloris-picker.defaults.focus_input', true));
    }

    public function shouldSelectInput(): bool
    {
        return (bool) ($this->evaluate($this->selectInput) ?? config('zeus-coloris-picker.defaults.select_input', false));
    }

    public function shouldWrap(): bool
    {
        return (bool) ($this->evaluate($this->wrap) ?? config('zeus-coloris-picker.defaults.wrap', true));
    }

    public function isRtl(): ?bool
    {
        $rtl = $this->evaluate($this->rtl);

        return $rtl === null ? null : (bool) $rtl;
    }

    public function isInline(): bool
    {
        return (bool) ($this->evaluate($this->inline) ?? config('zeus-coloris-picker.defaults.inline', false));
    }

    public function getDefaultColor(): string
    {
        return (string) ($this->evaluate($this->defaultColor) ?? config('zeus-coloris-picker.defaults.default_color', '#000000'));
    }

    public function getA11y(): array
    {
        $defaults = [
            'open' => __('zeus-coloris-picker::coloris-picker.a11y.open'),
            'close' => __('zeus-coloris-picker::coloris-picker.a11y.close'),
            'clear' => __('zeus-coloris-picker::coloris-picker.a11y.clear'),
            'marker' => __('zeus-coloris-picker::coloris-picker.a11y.marker'),
            'hueSlider' => __('zeus-coloris-picker::coloris-picker.a11y.hue_slider'),
            'alphaSlider' => __('zeus-coloris-picker::coloris-picker.a11y.alpha_slider'),
            'input' => __('zeus-coloris-picker::coloris-picker.a11y.input'),
            'format' => __('zeus-coloris-picker::coloris-picker.a11y.format'),
            'swatch' => __('zeus-coloris-picker::coloris-picker.a11y.swatch'),
            'instruction' => __('zeus-coloris-picker::coloris-picker.a11y.instruction'),
        ];

        $custom = $this->evaluate($this->a11y);

        return is_array($custom) ? array_merge($defaults, $custom) : $defaults;
    }

    public function getOnChangeCallback(): ?string
    {
        $callback = $this->evaluate($this->onChangeCallback);

        return is_string($callback) ? $callback : null;
    }

    public function hasRecentColors(): bool
    {
        return (bool) ($this->evaluate($this->hasRecentColors) ?? config('zeus-coloris-picker.defaults.recent_colors', true));
    }

    public function getMaxRecentColors(): int
    {
        return max(0, (int) ($this->evaluate($this->maxRecentColors) ?? config('zeus-coloris-picker.defaults.max_recent_colors', 7)));
    }

    public function getRecentColorsStorageKey(): string
    {
        return (string) ($this->evaluate($this->recentColorsStorageKey) ?? config('zeus-coloris-picker.defaults.recent_colors_storage_key', 'zeus_coloris_recent_colors'));
    }

    public function getCssAssetUrl(): string
    {
        return (string) config('zeus-coloris-picker.assets.css', 'https://cdn.jsdelivr.net/npm/@melloware/coloris@0.25.0/dist/coloris.min.css');
    }

    public function getJsAssetUrl(): string
    {
        return (string) config('zeus-coloris-picker.assets.js', 'https://cdn.jsdelivr.net/npm/@melloware/coloris@0.25.0/dist/umd/coloris.min.js');
    }

    public function getGlobalColorisConfig(): array
    {
        $config = [
            'wrap' => $this->shouldWrap(),
            'inline' => $this->isInline(),
            'defaultColor' => $this->getDefaultColor(),
            'a11y' => $this->getA11y(),
        ];

        $rtl = $this->isRtl();

        if ($rtl !== null) {
            $config['rtl'] = $rtl;
        }

        return $config;
    }

    public function getColorisConfig(): array
    {
        $config = [
            'theme' => $this->getTheme(),
            'themeMode' => $this->getThemeMode(),
            'margin' => $this->getMargin(),
            'format' => $this->getFormat(),
            'formatToggle' => $this->hasFormatToggle(),
            'alpha' => $this->hasAlpha(),
            'swatchesOnly' => $this->isSwatchesOnly(),
            'clearButton' => $this->hasClearButton(),
            'clearLabel' => $this->getClearLabel(),
            'closeButton' => $this->hasCloseButton(),
            'closeLabel' => $this->getCloseLabel(),
            'focusInput' => $this->shouldFocusInput(),
            'selectInput' => $this->shouldSelectInput(),
        ];

        $parent = $this->getParent();

        if ($parent !== null) {
            $config['parent'] = $parent;
        }

        return $config;
    }
}
