<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Minishlink\WebPush\VAPID;

class GenerateVapidKeys extends Command
{
    protected $signature = 'webpush:generate';
    protected $description = 'Generate VAPID keys for web push notifications';

    public function handle()
    {
        $vapid = VAPID::createVapidKeys();

        $this->info('VAPID keys generated successfully!');
        $this->info('Add these to your .env file:');
        $this->info('VAPID_PUBLIC_KEY=' . $vapid['publicKey']);
        $this->info('VAPID_PRIVATE_KEY=' . $vapid['privateKey']);
    }
} 