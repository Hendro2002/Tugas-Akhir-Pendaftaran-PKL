<?php

namespace App\Providers;

use App\Events\StatusPendaftaranBerubah;
use App\Listeners\KirimNotifikasiListener;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Pemetaan event → listener.
     */
    protected $listen = [
        StatusPendaftaranBerubah::class => [
            KirimNotifikasiListener::class,
        ],
    ];
}
