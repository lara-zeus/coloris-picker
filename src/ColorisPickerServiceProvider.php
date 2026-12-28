<?php

namespace LaraZeus\ColorisPicker;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class ColorisPickerServiceProvider extends PackageServiceProvider
{
    public static string $name = 'zeus-coloris-picker';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasConfigFile()
            ->hasViews()
            ->hasTranslations();
    }
}
