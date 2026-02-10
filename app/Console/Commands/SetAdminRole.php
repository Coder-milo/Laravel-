<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SetAdminRole extends Command
{
    protected $signature = 'user:set-admin {email}';
    protected $description = 'Set a user as admin by email';

    public function handle()
    {
        $email = $this->argument('email');
        
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            $this->error("User with email {$email} not found!");
            return 1;
        }
        
        $user->role = 'admin';
        $user->save();
        
        $this->info("✓ User '{$user->name}' ({$email}) is now an admin!");
        
        // Show all users and their roles
        $this->info("\nAll users:");
        $users = User::all();
        foreach ($users as $u) {
            $this->line("  - {$u->name} ({$u->email}): {$u->role}");
        }
        
        return 0;
    }
}
