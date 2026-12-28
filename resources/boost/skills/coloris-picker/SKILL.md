---
name: zeus-coloris-picker
description: Use when adding or customizing a Coloris JS color picker form field with themes, swatches, alpha, format toggle, or recent colors using lara-zeus/coloris-picker in Filament.
---

# Lara Zeus Coloris Picker

## Overview & Requirements
`lara-zeus/coloris-picker` provides the `ColorisPicker` form component for FilamentPHP powered by Coloris JS (`@melloware/coloris@0.25.0`).
- **PHP**: `^8.4`
- **Filament**: `^5.0`
- **Package Name**: `lara-zeus/coloris-picker` (Service Provider: `LaraZeus\ColorisPicker\ColorisPickerServiceProvider`)

## Installation
```bash
composer require lara-zeus/coloris-picker
```

## Configuration & Migrations
No migrations are required. Optionally publish the config file to override CDN asset URLs or package-wide defaults:
```bash
php artisan vendor:publish --tag="zeus-coloris-picker-config"
```

Key config options in `config/zeus-coloris-picker.php`:
- `assets.css` / `assets.js`: Loaded lazily via Filament's `x-load-css` and `x-load-js`. Override with local/self-hosted URLs when needed.
- `defaults`: `theme` (`'pill'`), `theme_mode` (`'auto'`), `margin` (`2`), `format` (`'hex'`), `format_toggle` (`false`), `alpha` (`false`), `swatches`, `swatches_only` (`false`), `close_button` (`false`), `focus_input` (`true`), `select_input` (`false`), `wrap` (`true`), `inline` (`false`), `default_color` (`'#000000'`), `recent_colors` (`true`), `max_recent_colors` (`7`), `recent_colors_storage_key` (`'zeus_coloris_recent_colors'`).

## Filament Panel Registration
No panel plugin registration is required. Use `LaraZeus\ColorisPicker\Components\ColorisPicker` directly in your Filament form schema.

## Core Usage & Examples
All fluent methods accept a static value or a `Closure`.

```php
use LaraZeus\ColorisPicker\Components\ColorisPicker;

ColorisPicker::make('brand_color')
    ->label('Theme Accent Color')
    ->default('#32CD32')
    ->polaroid() // or ->defaultTheme(), ->large(), ->pill(), ->theme('...')
    ->autoTheme() // or ->light(), ->dark(), ->themeMode('...')
    ->margin(4)
    ->hex() // or ->rgb(), ->hsl(), ->autoFormat(), ->format('...')
    ->formatToggle()
    ->alpha()
    ->swatches(['#264653', '#2a9d8f', '#e9c46a', '#f4a261', '#e76f51'])
    ->swatchesOnly(false)
    ->clearButton()
    ->clearLabel('Reset')
    ->closeButton()
    ->closeLabel('Done')
    ->recentColors()
    ->maxRecentColors(7)
    ->recentColorsStorageKey('my_app_recent_colors')
    ->parent('.fi-modal-content')
    ->onChange("console.log('Selected:', color, inputEl)")
    ->required();
```

### Global Options
These options are applied once globally on Coloris initialization:
```php
ColorisPicker::make('color')
    ->wrap(true)
    ->rtl(null) // null auto-detects from document.documentElement.dir
    ->inline(false)
    ->defaultColor('#000000')
    ->a11y([
        'open' => 'Open color picker',
        'close' => 'Close color picker',
    ]);
```

## Common Pitfalls / Anti-Patterns
- **Conflicting global options on the same page**: `initGlobalColoris()` runs once per page (`window.__zeusColorisInitialized`). If multiple `ColorisPicker` fields exist on the same page, the first initialized field's `wrap`, `rtl`, `inline`, `defaultColor`, and `a11y` settings win.
- **`onChange()` expects JS, not a PHP Closure**: `->onChange()` passes a string body to `new Function('color', 'inputEl', callback)`. Use Livewire state hooks (`->live()`, `->afterStateUpdated(...)`) for server-side reactions.
- **Hidden clear button on required fields**: `hasClearButton()` automatically returns `false` when `->required()` is set unless you explicitly call `->clearButton(true)`.
- **Preset swatches excluded from recent colors**: When `coloris:close` fires, `saveRecentColor()` persists the color to `localStorage` only if it is not already in `baseSwatches`.
