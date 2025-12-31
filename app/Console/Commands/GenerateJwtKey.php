<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GenerateJwtKey extends Command
{
    protected $signature = 'jwt:generate-key';
    protected $description = 'Decode and save the JWT public and private key to storage path';

    public function handle()
    {
        // گرفتن مقدار کلید از config
        $keyPublic = base64_decode(config('auth.app.public_key'));
        $keyPrivate = base64_decode(config('auth.app.private_key'));

        // تعیین مسیر ذخیره‌سازی کلید
        $pathPublic = config('jwt.keys.public');
        $pathPrivate = config('jwt.keys.private');

        if (!$keyPublic) {
            $this->error('Public key not found in config!');
            return;
        }

        if (!$keyPrivate) {
            $this->error('Private key not found in config!');
            return;
        }

        $directory = dirname($pathPublic);
        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        // ذخیره‌سازی کلید در مسیر مشخص‌شده
        file_put_contents($pathPublic, $keyPublic);
        file_put_contents($pathPrivate, $keyPrivate);

        // نمایش پیام موفقیت
        $this->info("✅ JWT public key has been successfully stored at: $pathPublic");
        $this->info("✅ JWT private key has been successfully stored at: $pathPrivate");
    }
}
