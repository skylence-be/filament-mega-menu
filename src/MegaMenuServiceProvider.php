<?php

declare(strict_types=1);

namespace Skylence\FilamentMegaMenu;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class MegaMenuServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-mega-menu';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasConfigFile()
            ->hasViews();
    }
}
