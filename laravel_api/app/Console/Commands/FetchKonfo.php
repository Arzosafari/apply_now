<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\StudyProgram;
use Illuminate\Support\Facades\Http;

class FetchKonfo extends Command
{
    protected $signature = 'fetch:konfo';
    protected $description = 'Fetch study programs from Konfo/Opintopolku (Finland)';

    public function handle()
    {
        $this->info('Fetching Konfo programmes...');

        // Konfo API integration placeholder
        // In production, implement actual Konfo API call

        $this->info('Konfo fetch completed.');
        return Command::SUCCESS;
    }
}
