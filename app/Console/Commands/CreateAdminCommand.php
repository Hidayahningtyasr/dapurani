<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CreateAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create-admin-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create an admin user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = 'admin@dapurani.com';
        $user = \App\Models\User::where('email', $email)->first();

        if ($user) {
            $this->info('Admin user already exists!');
            return;
        }

        \App\Models\User::create([
            'name' => 'Admin',
            'email' => $email,
            'password' => bcrypt('admin123'),
            'is_admin' => true,
        ]);

        $this->info('Admin user created successfully!');
        $this->info('Email: ' . $email);
        $this->info('Password: admin123');
    }
}
