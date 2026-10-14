<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class SetAdminGatePinCommand extends Command
{
    /**
     * The name and signature of the console command.
     * @var string
     */
    protected $signature = 'gate:set-pin {pin? : 8 digit PIN for Admin Gate}';

    /**
     * The console command description.
     * @var string
     */
    protected $description = 'Mengatur atau memperbarui PIN Admin Gate dan menyimpan hash ke file .env';

    public function handle(): int
    {
        $pin = $this->argument('pin');
        if (blank($pin)) {
            $pin = (string) $this->secret('Masukkan 8 digit PIN baru:');
            $confirm = (string) $this->secret('Konfirmasi 8 digit PIN baru:');
            if ($pin !== $confirm) {
                $this->error('PIN konfirmasi tidak cocok. Pembatalan pengaturan PIN.');

                return self::FAILURE;
            }
        }

        if (! preg_match('/^\d{8}$/', (string) $pin)) {
            $this->error('PIN wajib terdiri dari tepat 8 digit angka.');

            return self::FAILURE;
        }

        $hash = Hash::make((string) $pin);
        $envPath = base_path('.env');
        if (! File::exists($envPath)) {
            $this->error('File .env tidak ditemukan.');

            return self::FAILURE;
        }

        $envContent = File::get($envPath);
        $keyPattern = '/^ADMIN_GATE_PIN_HASH=.*$/m';
        $newLine = 'ADMIN_GATE_PIN_HASH="'.$hash.'"';
        if (preg_match($keyPattern, $envContent)) {
            $envContent = preg_replace_callback($keyPattern, fn () => $newLine, $envContent);
        } else {
            $envContent .= "\n".$newLine."\n";
        }

        File::put($envPath, $envContent);
        config(['admin_gate.pin_hash' => $hash]);

        $this->info('PIN Admin Gate berhasil diperbarui!');
        $this->line('Hash baru telah disimpan ke .env sebagai ADMIN_GATE_PIN_HASH.');
        $this->line('PIN aktif: '.$pin);

        return self::SUCCESS;
    }
}
