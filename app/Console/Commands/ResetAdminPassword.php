<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class ResetAdminPassword extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:reset-password {email=admin@dapurani.com} {password?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset password for admin user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $password = $this->argument('password') ?? 'password123';

        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error('User not found!');
            return 1;
        }

        $user->password = Hash::make($password);
        $user->save();

        $this->info("Password for {$user->email} has been reset!");
        $this->line("New password: {$password}");

        return 0;
    }
}
