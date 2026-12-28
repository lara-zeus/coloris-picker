<?php

namespace Tests;

use LaraZeus\ColorisPicker\ColorisPickerServiceProvider;
use Orchestra\Testbench\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            ColorisPickerServiceProvider::class,
        ];
    }
}
