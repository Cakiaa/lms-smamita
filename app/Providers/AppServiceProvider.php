<?php

namespace App\Providers;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Daftarkan SEMUA permission sebagai Gate secara dinamis.
        // Super admin otomatis lolos lewat Gate::before.
        Gate::before(fn (User $user) => $user->isSuperAdmin() ? true : null);

        if ($this->app->runningInConsole() === false || $this->permissionsTableReady()) {
            try {
                foreach (Permission::pluck('name') as $name) {
                    Gate::define($name, fn (User $user) => $user->hasPermission($name));
                }
            } catch (\Throwable $e) {
                // Tabel belum termigrasi (saat migrate/seed pertama) — abaikan.
            }
        }
    }

    private function permissionsTableReady(): bool
    {
        try { return Schema::hasTable('permissions'); }
        catch (\Throwable $e) { return false; }
    }
}
