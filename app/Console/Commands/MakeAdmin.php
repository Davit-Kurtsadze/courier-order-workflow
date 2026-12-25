<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class MakeAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:make-admin {email}';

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
        $email = $this->argument('email');
        $user = \App\Models\User::where('email', $email)->first();

        if ($user) {
            $user->role = 'admin';
            $user->save();
            $this->info("მომხმარებელი {$email} ახლა ადმინია!");
        } else {
            $this->error("მომხმარებელი ვერ მოიძებნა.");
        }
    }
}
