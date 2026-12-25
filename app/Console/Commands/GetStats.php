<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GetStats extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:get-stats';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = \App\Models\Restaurant::count();
        $this->info("სისტემაში სულ რეგისტრირებულია {$count} რესტორანი.");
    }
}
