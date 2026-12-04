<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

#[Signature('app:create-super-admin')]
#[Description('Create a platform super administrator')]
class CreateSuperAdmin extends Command
{
    public function handle(): int
    {
        $data = [
            'name' => text('Name', required: true),
            'email' => strtolower(text('Email', required: true)),
            'password' => password('Password', required: true),
        ];

        $validator = Validator::make($data, [
            'name' => ['required', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', Password::defaults()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        (new User([...$data, 'role' => 'super_admin']))->forceFill(['email_verified_at' => now()])->save();

        $this->info('Super admin created. Multi-factor authentication is set up at first sign-in.');

        return self::SUCCESS;
    }
}
