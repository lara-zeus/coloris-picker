---
title: Configuration
weight: 2
---

## Publishing Config

Publish the package configuration file to customize global defaults or self-host the Coloris JS/CSS assets:

```bash
php artisan vendor:publish --tag="zeus-coloris-picker-config"
```

## Publishing Translations

Publish the language files (`en` and `ar` included) to customize button labels and accessibility (`a11y`) strings:

```bash
php artisan vendor:publish --tag="zeus-coloris-picker-translations"
```

## Config Options

`config/zeus-coloris-picker.php` provides:

- `assets.css` — URL for the Coloris stylesheet (loaded lazily via `x-load-css`).
- `assets.js` — URL for the Coloris UMD script (loaded lazily via `x-load-js`).
- `defaults.*` — Default values for `theme`, `theme_mode`, `margin`, `format`, `format_toggle`, `alpha`, `swatches`, `swatches_only`, `close_button`, `focus_input`, `select_input`, `wrap`, `inline`, `default_color`, `recent_colors`, `max_recent_colors`, and `recent_colors_storage_key`.
