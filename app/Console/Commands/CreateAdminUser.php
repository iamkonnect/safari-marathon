<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

#[Signature('admin:create')]
#[Description('Create the initial marathon administrator')]
class CreateAdminUser extends Command
{
    public function handle(): int
    {
        if (User::query()->where('role', UserRole::SuperAdmin->value)->exists()) {
            $this->error('A super administrator already exists.');

            return self::FAILURE;
        }

        $name = trim((string) $this->ask('Admin name'));
        $email = trim((string) $this->ask('Admin email'));
        $password = (string) $this->secret('Password');
        $passwordConfirmation = (string) $this->secret('Confirm password');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }

        User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => UserRole::SuperAdmin,
            'active' => true,
        ]);

        $this->info('Super administrator created.');

        return self::SUCCESS;
    }
}
