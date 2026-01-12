<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class ResetSuperAdminPassword extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:reset-superadmin-password {--password=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset the password for the superadmin user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = 'superadmin@ss-data.com';
        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("User with email {$email} not found!");
            return 1;
        }

        $password = $this->option('password') ?: 'SuperAdmin@2024!Secure';
        
        $user->password = Hash::make($password);
        $user->save();

        $this->info("Password reset successfully for {$email}");
        $this->line("New password: {$password}");
        
        return 0;
    }
}




















































