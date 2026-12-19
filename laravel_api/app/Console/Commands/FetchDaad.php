<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\StudyProgram;
use Illuminate\Support\Facades\Http;

class FetchDaad extends Command
{
    protected $signature = 'fetch:daad';
    protected $description = 'Fetch study programs from DAAD';

    public function handle()
    {
        $this->info('Fetching DAAD programmes...');

        // DAAD API integration placeholder
        // In production, implement actual DAAD API call

        $this->info('DAAD fetch completed.');
        return Command::SUCCESS;
    }
}
