<?php

namespace Kyledoesdev\Essentials\Providers;

use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Support\ServiceProvider;
use Kyledoesdev\Essentials\Services\TimezoneService;

class MacroServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->bootCarbonMacros();
    }

    private function bootCarbonMacros(): void
    {
        Carbon::macro('inUserTimezone', fn () => $this->tz(app(TimezoneService::class)->forDisplay()));
        CarbonImmutable::macro('inUserTimezone', fn () => $this->tz(app(TimezoneService::class)->forDisplay()));
    }
}
