# Zeus Coloris Picker

A FilamentPHP v5 color picker form field powered by [Coloris JS](https://github.com/mdbassit/Coloris) with themes, swatches, alpha channel, format toggle, RTL support, accessibility labels, and `localStorage` recent colors.

## Installation

```bash
composer require lara-zeus/coloris-picker
```

Optionally publish the config file or translations:

```bash
php artisan vendor:publish --tag="zeus-coloris-picker-config"
php artisan vendor:publish --tag="zeus-coloris-picker-translations"
```

## Usage

```php
use LaraZeus\ColorisPicker\Components\ColorisPicker;

ColorisPicker::make('brand_color')
    ->label('Theme Accent Color')
    ->default('#32CD32')
    ->polaroid()
    ->autoTheme()
    ->hex()
    ->formatToggle()
    ->alpha()
    ->closeButton()
    ->clearButton()
    ->recentColors()
    ->maxRecentColors(7)
    ->swatches([
        '#ffffff', '#d4d4d4', '#a3a3a3', '#737373', '#404040', '#171717', '#000000',
        '#ef4444', '#f97316', '#eab308', '#22c55e', '#06b6d4', '#3b82f6', '#a855f7',
    ])
    ->required();
```

## Features

- All **Coloris JS v0.25.0** per-instance options (`theme`, `themeMode`, `margin`, `format`, `formatToggle`, `alpha`, `swatches`, `swatchesOnly`, `clearButton`, `clearLabel`, `closeButton`, `closeLabel`, `focusInput`, `selectInput`, `parent`, `onChange`)
- Global Coloris options (`wrap`, `rtl`, `inline`, `defaultColor`, `a11y`)
- Fluent helper methods (`defaultTheme()`, `large()`, `polaroid()`, `pill()`, `light()`, `dark()`, `autoTheme()`, `hex()`, `rgb()`, `hsl()`, `autoFormat()`)
- Closure support on all option methods
- Automatic `localStorage` recent colors tracking with configurable key and limit
- Built-in English and Arabic translations (including `a11y` labels)
- Lazy asset loading via Filament's `x-load-css` / `x-load-js`

## Testing & Quality

```bash
composer test
composer analyse
composer pint
```

## Support

- [Docs](https://larazeus.com/coloris-picker)
- [GitHub Issues](https://github.com/lara-zeus/coloris-picker/issues)
- [Contact](https://larazeus.com/contact-us)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
