<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\StudyProgram;
use Illuminate\Support\Facades\Http;

class FetchDoctum extends Command
{
    protected $signature = 'fetch:doctum';
    protected $description = 'Fetch PhD programs from Doctum (UK)';

    public function handle()
    {
        $this->info('Fetching Doctum PhD programmes...');

        // Doctum API integration placeholder
        // In production, implement actual Doctum API call

        $this->info('Doctum fetch completed.');
        return Command::SUCCESS;
    }
}
