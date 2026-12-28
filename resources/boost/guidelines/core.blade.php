# Lara Zeus Coloris Picker (`lara-zeus/coloris-picker`)

FilamentPHP color picker form field powered by Coloris JS with themes, swatches, alpha channel, format toggle, and recent colors persisted in `localStorage`.

## Key Classes
- **Form Component**: `LaraZeus\ColorisPicker\Components\ColorisPicker` (extends `Filament\Forms\Components\Field`)
- **Service Provider**: `LaraZeus\ColorisPicker\ColorisPickerServiceProvider` (`$name = 'zeus-coloris-picker'`)
- **Config File**: `config/zeus-coloris-picker.php` (asset URLs and package-wide defaults)

## Rules & Anti-Patterns
- **No Filament Panel Plugin**: Do not register a panel plugin; use `ColorisPicker` directly in Filament form schemas.
- **No Migrations**: State is stored as a plain color string column (e.g. `string` / `nullable`).
- **Global Coloris Options**: `wrap`, `rtl`, `inline`, `defaultColor`, and `a11y` are applied once globally when Coloris initializes (`window.__zeusColorisInitialized`). Avoid mixing conflicting global values across multiple pickers on the same page.
- **Clear Button Default**: `hasClearButton()` defaults to `! $this->isRequired()` unless explicitly overridden with `->clearButton(...)`.
- **Self-Hosted Assets**: Override `zeus-coloris-picker.assets.css` and `zeus-coloris-picker.assets.js` in `config/zeus-coloris-picker.php` if CDN access (jsDelivr `@melloware/coloris@0.25.0`) is restricted.
- **JS `onChange` Callback**: `->onChange()` takes a JavaScript function body string executed with `(color, inputEl)` arguments, not a PHP closure.
