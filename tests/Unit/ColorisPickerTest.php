<?php

use LaraZeus\ColorisPicker\Components\ColorisPicker;

it('uses the expected default view and configuration', function () {
    $field = ColorisPicker::make('color');

    expect($field->getView())->toBe('zeus-coloris-picker::components.coloris-picker')
        ->and($field->getTheme())->toBe('pill')
        ->and($field->getThemeMode())->toBe('auto')
        ->and($field->getMargin())->toBe(2)
        ->and($field->getFormat())->toBe('hex')
        ->and($field->hasFormatToggle())->toBeFalse()
        ->and($field->hasAlpha())->toBeFalse()
        ->and($field->isSwatchesOnly())->toBeFalse()
        ->and($field->hasClearButton())->toBeTrue()
        ->and($field->hasCloseButton())->toBeFalse()
        ->and($field->shouldFocusInput())->toBeTrue()
        ->and($field->shouldSelectInput())->toBeFalse()
        ->and($field->shouldWrap())->toBeTrue()
        ->and($field->isRtl())->toBeNull()
        ->and($field->isInline())->toBeFalse()
        ->and($field->getDefaultColor())->toBe('#000000')
        ->and($field->hasRecentColors())->toBeTrue()
        ->and($field->getMaxRecentColors())->toBe(7)
        ->and($field->getRecentColorsStorageKey())->toBe('zeus_coloris_recent_colors')
        ->and($field->getSwatches())->not->toBeEmpty();
});

it('supports fluent theme, mode, and format helpers', function () {
    $field = ColorisPicker::make('accent')
        ->polaroid()
        ->dark()
        ->hsl();

    expect($field->getTheme())->toBe('polaroid')
        ->and($field->getThemeMode())->toBe('dark')
        ->and($field->getFormat())->toBe('hsl');

    $field->large()->light()->rgb();

    expect($field->getTheme())->toBe('large')
        ->and($field->getThemeMode())->toBe('light')
        ->and($field->getFormat())->toBe('rgb');

    $field->defaultTheme()->autoTheme()->autoFormat();

    expect($field->getTheme())->toBe('default')
        ->and($field->getThemeMode())->toBe('auto')
        ->and($field->getFormat())->toBe('auto');

    $field->pill()->hex();

    expect($field->getTheme())->toBe('pill')
        ->and($field->getFormat())->toBe('hex');
});

it('supports all coloris instance and global options including closures', function () {
    $field = ColorisPicker::make('brand_color')
        ->parent(fn (): string => '.fi-modal-content')
        ->margin(fn (): int => 6)
        ->formatToggle(fn (): bool => true)
        ->alpha(fn (): bool => true)
        ->swatches(fn (): array => ['#ff0000', '#00ff00'])
        ->swatchesOnly(fn (): bool => true)
        ->clearButton(fn (): bool => false)
        ->clearLabel(fn (): string => 'Reset')
        ->closeButton(fn (): bool => true)
        ->closeLabel(fn (): string => 'Done')
        ->focusInput(fn (): bool => false)
        ->selectInput(fn (): bool => true)
        ->wrap(fn (): bool => false)
        ->rtl(fn (): bool => true)
        ->inline(fn (): bool => true)
        ->defaultColor(fn (): string => '#123456')
        ->a11y(fn (): array => ['open' => 'Pick a color'])
        ->onChange(fn (): string => 'console.log(color)')
        ->recentColors(fn (): bool => false)
        ->maxRecentColors(fn (): int => -5)
        ->recentColorsStorageKey(fn (): string => 'custom_recent_key');

    expect($field->getParent())->toBe('.fi-modal-content')
        ->and($field->getMargin())->toBe(6)
        ->and($field->hasFormatToggle())->toBeTrue()
        ->and($field->hasAlpha())->toBeTrue()
        ->and($field->getSwatches())->toBe(['#ff0000', '#00ff00'])
        ->and($field->isSwatchesOnly())->toBeTrue()
        ->and($field->hasClearButton())->toBeFalse()
        ->and($field->getClearLabel())->toBe('Reset')
        ->and($field->hasCloseButton())->toBeTrue()
        ->and($field->getCloseLabel())->toBe('Done')
        ->and($field->shouldFocusInput())->toBeFalse()
        ->and($field->shouldSelectInput())->toBeTrue()
        ->and($field->shouldWrap())->toBeFalse()
        ->and($field->isRtl())->toBeTrue()
        ->and($field->isInline())->toBeTrue()
        ->and($field->getDefaultColor())->toBe('#123456')
        ->and($field->getA11y()['open'])->toBe('Pick a color')
        ->and($field->getA11y()['close'])->toBe('Close color picker')
        ->and($field->getOnChangeCallback())->toBe('console.log(color)')
        ->and($field->hasRecentColors())->toBeFalse()
        ->and($field->getMaxRecentColors())->toBe(0)
        ->and($field->getRecentColorsStorageKey())->toBe('custom_recent_key');
});

it('hides the clear button automatically when the field is required unless overridden', function () {
    $required = ColorisPicker::make('primary')->required();

    expect($required->hasClearButton())->toBeFalse();

    $overridden = ColorisPicker::make('secondary')->required()->clearButton(true);

    expect($overridden->hasClearButton())->toBeTrue();
});

it('builds structured global and instance coloris config arrays', function () {
    $field = ColorisPicker::make('color')
        ->parent('#drawer')
        ->rtl(false);

    $globalConfig = $field->getGlobalColorisConfig();
    $instanceConfig = $field->getColorisConfig();

    expect($globalConfig)
        ->toHaveKeys(['wrap', 'inline', 'defaultColor', 'a11y', 'rtl'])
        ->and($globalConfig['rtl'])->toBeFalse()
        ->and($instanceConfig)
        ->toHaveKeys([
            'theme',
            'themeMode',
            'margin',
            'format',
            'formatToggle',
            'alpha',
            'swatchesOnly',
            'clearButton',
            'clearLabel',
            'closeButton',
            'closeLabel',
            'focusInput',
            'selectInput',
            'parent',
        ])
        ->and($instanceConfig['parent'])->toBe('#drawer');
});

it('loads arabic translations for buttons and a11y labels', function () {
    app()->setLocale('ar');

    $field = ColorisPicker::make('color');

    expect($field->getClearLabel())->toBe('مسح')
        ->and($field->getCloseLabel())->toBe('إغلاق')
        ->and($field->getA11y()['open'])->toBe('فتح منتقي الألوان');
});
