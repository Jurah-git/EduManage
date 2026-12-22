<?php

namespace App\Services;

use App\Models\Ecole;
use Illuminate\Support\Facades\DB;

class DemoService
{
    public static function settings(bool $lock = false): object
    {
        $query = DB::table('demo_settings')->where('id', 1);
        return ($lock ? $query->lockForUpdate() : $query)->first()
            ?? throw new \RuntimeException('Paramètres démo absents.');
    }

    public static function activeCount(): int
    {
        return Ecole::query()->whereNotNull('demo_started_at')
            ->whereNull('demo_converted_at')->where('statut', 'active')
            ->where('demo_expires_at', '>', now())->count();
    }

    public static function unreadCount(): int
    {
        return Ecole::query()->whereNotNull('demo_started_at')
            ->whereNull('demo_seen_at')->count();
    }
}
