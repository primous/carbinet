<?php

namespace App\Observers;

use App\Models\ParametreCabinet;
use App\Support\CabinetSettings;
use Illuminate\Support\Facades\Cache;

class CabinetCacheObserver
{
    public function saved(): void
    {
        $this->flush();
    }

    public function deleted(): void
    {
        $this->flush();
    }

    public function restored(): void
    {
        $this->flush();
    }

    private function flush(): void
    {
        Cache::forget(ParametreCabinet::CACHE_KEY);
        Cache::forget('cabinet.piliers.with_services');
        CabinetSettings::flush();
    }
}
