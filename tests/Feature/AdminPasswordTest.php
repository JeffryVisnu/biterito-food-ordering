<?php

namespace Tests\Feature;

use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class AdminPasswordTest extends TestCase
{
    use RefreshDatabase;

    private function seedAdmin(): void
    {
        config(['admin.email' => 'admin@example.com', 'admin.password' => 'password-awal-tes']);
        $this->seed(AdminSeeder::class);
    }

    private function login(string $password)
    {
        return $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => $password]);
    }

    public function test_seeder_menolak_jalan_tanpa_password(): void
    {
        config(['admin.password' => null]);

        $this->expectException(RuntimeException::class);
        $this->seed(AdminSeeder::class);
    }

    public function test_seeder_memakai_password_dari_konfigurasi(): void
    {
        $this->seedAdmin();

        $this->login('password-awal-tes')->assertRedirect('/admin/dashboard');
    }

    public function test_ganti_password_mematikan_password_dan_sesi_lama(): void
    {
        $this->seedAdmin();
        config(['session.driver' => 'database']);
        DB::table('sessions')->insert(['id' => 'sesi-lama', 'payload' => '', 'last_activity' => time()]);

        $this->artisan('admin:password')
            ->expectsQuestion('Password baru (minimal 12 karakter)', 'password-baru-tes')
            ->expectsQuestion('Ulangi password baru', 'password-baru-tes')
            ->assertSuccessful();

        $this->assertDatabaseCount('sessions', 0);

        config(['session.driver' => 'array']);
        $this->login('password-awal-tes')->assertSessionHas('error');
        $this->login('password-baru-tes')->assertRedirect('/admin/dashboard');
    }

    public function test_password_pendek_ditolak(): void
    {
        $this->seedAdmin();

        $this->artisan('admin:password')
            ->expectsQuestion('Password baru (minimal 12 karakter)', 'pendek')
            ->assertFailed();

        $this->login('password-awal-tes')->assertRedirect('/admin/dashboard');
    }
}
