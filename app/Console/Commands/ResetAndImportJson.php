<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class ResetAndImportJson extends Command
{
    protected $signature = 'app:reset-import-json';
    protected $description = 'Reset database and import all dummy JSON data (rooms, schedules, power consumptions, users)';

    public function handle()
    {
        $this->info('Resetting database and importing dummy JSON data...');
        Artisan::call('migrate:fresh --seed');
        $this->info(Artisan::output());
        $this->info('Done! Database is clean and seeded.');
    }
}
