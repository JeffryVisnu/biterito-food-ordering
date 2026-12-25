<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ChangeAdminPassword extends Command
{
    protected $signature = 'admin:password {email? : Email admin, default dari ADMIN_EMAIL}';

    protected $description = 'Ganti password admin dan keluarkan semua sesi login yang masih aktif';

    public function handle(): int
    {
        $email = $this->argument('email') ?? config('admin.email');

        if (! DB::table('admins')->where('email', $email)->exists()) {
            $this->error("Admin dengan email {$email} tidak ditemukan.");

            return self::FAILURE;
        }

        $password = (string) $this->secret('Password baru (minimal 12 karakter)');

        if (mb_strlen($password) < 12) {
            $this->error('Password minimal 12 karakter.');

            return self::FAILURE;
        }

        if ($password !== $this->secret('Ulangi password baru')) {
            $this->error('Kedua password tidak sama.');

            return self::FAILURE;
        }

        DB::table('admins')->where('email', $email)->update([
            'password' => Hash::make($password),
            'updated_at' => now(),
        ]);

        // Orang yang sudah login dengan password lama tetap masuk sampai sesinya dihapus.
        if (config('session.driver') === 'database') {
            DB::table(config('session.table'))->delete();
            $this->info('Password admin diganti dan semua sesi login dihapus.');
        } else {
            $this->info('Password admin diganti.');
            $this->warn('Sesi login lama tidak dihapus karena SESSION_DRIVER bukan database.');
        }

        return self::SUCCESS;
    }
}
