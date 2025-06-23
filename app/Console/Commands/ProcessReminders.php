<?php

namespace App\Console\Commands;

use RCare\System\Services\ReminderService;
use Illuminate\Support\Facades\Log;
use Illuminate\Console\Command;

class ProcessReminders extends Command
{
    protected $signature = 'reminders:process';
    protected $description = 'Process and send reminders for pending questionnaires';

    protected $reminderService;

    public function __construct(ReminderService $reminderService)
    {
        parent::__construct();
        $this->reminderService = $reminderService;
    }

    public function handle()
    {
        // $this->info('Starting reminder processing...');
        Log::info("Scheduled command: ProcessReminders:scheduler");
        Log::info("Starting reminder processing...");
        $this->reminderService->processReminders();
        Log::info("Reminder processing completed.");
        // $this->info('Reminder processing completed.');
    }
} 