<?php

use App\Providers\AppServiceProvider;
use App\Providers\Filament\AdminPanelProvider;
use App\Providers\RouteServiceProvider;
use App\Providers\TelescopeServiceProvider;
use Torann\GeoIP\GeoIPServiceProvider;

return [
    AppServiceProvider::class,
    AdminPanelProvider::class,
    RouteServiceProvider::class,
    TelescopeServiceProvider::class,
    GeoIPServiceProvider::class,
];
