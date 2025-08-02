<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Pengguna;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // Definisikan semua gate (izin akses) berdasarkan id_peran
        $this->defineRoleGates();

        // Optional: Definisikan gate untuk fitur spesifik
        $this->defineFeatureGates();
    }

    /**
     * Definisikan gate untuk setiap role berdasarkan id_peran
     */
    protected function defineRoleGates()
    {
        // Gate untuk admin
        Gate::define('admin-access', function (Pengguna $user) {
            return $user->id_peran === Pengguna::ADMIN;
        });

        // Gate untuk petugas pendaftaran
        Gate::define('pendaftaran-access', function (Pengguna $user) {
            return $user->id_peran === Pengguna::PENDAFTARAN;
        });

        // Gate untuk dokter
        Gate::define('dokter-access', function (Pengguna $user) {
            return $user->id_peran === Pengguna::DOKTER;
        });

        // Gate untuk kasir
        Gate::define('kasir-access', function (Pengguna $user) {
            return $user->id_peran === Pengguna::KASIR;
        });

        // Gate untuk mengecek apakah user memiliki salah satu dari beberapa role
        Gate::define('has-any-role', function (Pengguna $user, ...$roles) {
            foreach ($roles as $role) {
                if ($user->id_peran === $role) {
                    return true;
                }
            }
            return false;
        });
    }

    /**
     * Definisikan gate untuk fitur spesifik (contoh)
     */
    protected function defineFeatureGates()
    {
        // Contoh: Hanya admin dan dokter yang bisa melihat laporan medis
        Gate::define('view-medical-reports', function (Pengguna $user) {
            return in_array($user->id_peran, [Pengguna::ADMIN, Pengguna::DOKTER]);
        });

        // Contoh: Hanya admin yang bisa manajemen user
        Gate::define('manage-users', function (Pengguna $user) {
            return $user->id_peran === Pengguna::ADMIN;
        });

        // Contoh: Petugas pendaftaran dan kasir bisa melihat daftar pasien
        Gate::define('view-patients', function (Pengguna $user) {
            return in_array($user->id_peran, [
                Pengguna::ADMIN,
                Pengguna::PENDAFTARAN,
                Pengguna::KASIR
            ]);
        });
    }
}