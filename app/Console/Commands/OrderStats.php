<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class OrderStats extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'order:stats';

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
        $count = \App\Models\Order::count();
        $this->info("სისტემაში სულ არის {$count} შეკვეთა.");
    }
}
