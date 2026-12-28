---
title: Assets
weight: 3
---

## Lazy Asset Loading

@zeus Coloris Picker loads Coloris CSS and JS lazily using Filament's built-in `x-load-css` and `x-load-js` directives, so the assets are only fetched on pages that actually render a `ColorisPicker` field.

## Self-Hosting Coloris

If you prefer not to load Coloris from the jsDelivr CDN, download `@melloware/coloris` into your `public/` directory (or bundle it with Vite) and update `config/zeus-coloris-picker.php`:

```php
'assets' => [
    'css' => asset('vendor/coloris/coloris.min.css'),
    'js' => asset('vendor/coloris/coloris.min.js'),
],
```

## Tailwind CSS

If you use a custom Filament theme, include the package views in your CSS `@source` paths:

```css
@source '../../../../vendor/lara-zeus/coloris-picker/resources/views/**/*.blade.php';
```
