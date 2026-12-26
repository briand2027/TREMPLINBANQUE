<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CreateAdminUser extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Create the initial administrator account securely';

    public function handle(): int
    {
        $email = Str::lower(trim((string) $this->ask('Administrator email')));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->components->error('Please enter a valid email address.');
            return self::FAILURE;
        }

        if (User::query()->where('email', $email)->exists()) {
            $this->components->error('A user with this email already exists.');
            return self::FAILURE;
        }

        $firstName = trim((string) $this->ask('First name'));
        $lastName = trim((string) $this->ask('Last name'));

        if ($firstName === '' || $lastName === '') {
            $this->components->error('First name and last name are required.');
            return self::FAILURE;
        }

        $password = (string) $this->secret('Password (at least 12 characters)');
        $confirmation = (string) $this->secret('Confirm password');

        if (strlen($password) < 12 || ! hash_equals($password, $confirmation)) {
            $this->components->error('The password must have at least 12 characters and both entries must match.');
            return self::FAILURE;
        }

        User::query()->create([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
            'status' => 'approved',
            'email_verified_at' => now(),
        ]);

        $this->components->info('Administrator created. Sign in at /administration/connexion.');

        return self::SUCCESS;
    }
}
