<?php

namespace App\Console\Commands;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Console\Command;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class CreateAdmin extends Command
{
    protected $signature = 'foodbridge:admin';

    protected $description = 'Create an admin account';

    public function handle(): int
    {
        $user = new User([
            'name' => text('Name', required: true),
            'email' => text('Email', required: true, validate: ['email' => 'email|unique:users']),
            'phone' => text('Phone number', required: true),
            'password' => password('Password', required: true, validate: ['password' => 'min:8']),
        ]);
        $user->role = Role::Admin;
        $user->save();

        $this->info("Admin {$user->email} created.");

        return self::SUCCESS;
    }
}
