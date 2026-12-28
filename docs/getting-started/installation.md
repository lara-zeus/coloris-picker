---
title: Installation
weight: 1
---

## Prerequisites

- PHP 8.4+
- Laravel 12+ / 13+
- FilamentPHP v5

## Installation

Install @zeus Coloris Picker via Composer:

```bash
composer require lara-zeus/coloris-picker
```

## Usage

Use `ColorisPicker` in any Filament form schema:

```php
use LaraZeus\ColorisPicker\Components\ColorisPicker;

ColorisPicker::make('brand_color')
    ->label('Theme Accent Color')
    ->default('#32CD32')
    ->alpha()
    ->formatToggle()
    ->swatches([
        '#ffffff', '#d4d4d4', '#a3a3a3', '#737373', '#404040', '#171717', '#000000',
        '#ef4444', '#f97316', '#eab308', '#22c55e', '#06b6d4', '#3b82f6', '#a855f7',
    ])
    ->required();
```

### Available Methods

All methods accept a static value or a `Closure`.

#### Themes & Mode

```php
ColorisPicker::make('color')
    ->theme('polaroid') // 'default', 'large', 'polaroid', 'pill'
    ->defaultTheme()
    ->large()
    ->polaroid()
    ->pill()
    ->themeMode('auto') // 'light', 'dark', 'auto'
    ->light()
    ->dark()
    ->autoTheme()
    ->margin(4);
```

#### Format & Alpha

```php
ColorisPicker::make('color')
    ->format('hex') // 'hex', 'rgb', 'hsl', 'auto'
    ->hex()
    ->rgb()
    ->hsl()
    ->autoFormat()
    ->formatToggle()
    ->alpha();
```

#### Swatches & Recent Colors

```php
ColorisPicker::make('color')
    ->swatches(['#264653', '#2a9d8f', '#e9c46a', '#f4a261', '#e76f51'])
    ->swatchesOnly()
    ->recentColors()
    ->maxRecentColors(7)
    ->recentColorsStorageKey('my_app_recent_colors');
```

#### Buttons, Input & Dialog

```php
ColorisPicker::make('color')
    ->clearButton()
    ->clearLabel('Reset')
    ->closeButton()
    ->closeLabel('Done')
    ->focusInput()
    ->selectInput()
    ->parent('.fi-modal-content');
```

#### Global Coloris Options

> Note: Coloris JS applies `wrap`, `rtl`, `inline`, `defaultColor`, and `a11y` globally on initialization.

```php
ColorisPicker::make('color')
    ->wrap(true)
    ->rtl(true) // null auto-detects from document dir
    ->inline(false)
    ->defaultColor('#000000')
    ->a11y([
        'open' => 'Open color picker',
        'close' => 'Close color picker',
    ]);
```

#### JavaScript `onChange` Callback

```php
ColorisPicker::make('color')
    ->onChange("console.log('Selected:', color, inputEl)");
```
