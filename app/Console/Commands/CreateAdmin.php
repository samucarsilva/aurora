<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Rules\ReservedUsername;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdmin extends Command
{

    /**
     * The name and signature of the console command.
     */

    protected $signature = 'aurora:admin';

    /**
     * The console command description.
     */

    protected $description = 'Creates a new admin user';

    /**
     * Execute the console command.
     */

    public function handle()
    {

        $this->info('--- Registering a New Admin ---');

        $name = $this->ask('Enter the admin name');

        $this->comment('The username must contain only letters, numbers, dashes and underscores.');
        $username = $this->ask('Enter admin username');

        $email = $this->ask('Enter the admin e-mail');

        $this->comment('The password must be at least 12 characters long and contain uppercase and lowercase letters, numbers, and symbols.');
        $password = $this->secret('Create a password');

        // Custom error messages.

        $messages = [
            'name.required' => 'Please enter the administrator\'s full name.',
            'name.max' => 'The name cannot exceed :max characters.',
            'name.regex' => 'The name can only contain letters, spaces, hyphens, and apostrophes.',
            'username.required' => 'Please enter a username.',
            'username.min' => 'The username must be at least :min characters long.',
            'username.max' => 'The username cannot exceed :max characters.',
            'username.regex' => 'The username can only contain letters, numbers, dots, underscores, and hyphens.',
            'username.unique' => 'This username is already taken.',
            'username.reserved' => 'This username is reserved by the system and cannot be used.',
            'email.required' => 'An email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already registered.',
            'password.required' => 'Please create a password.',
            'password.min' => 'For security, administrator passwords must be at least :min characters long.'
        ];

        // Validating the data.

        $validator = Validator::make([
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'password' => $password
        ], 

        [
            'name' => [
                'required',
                'string',
                'min:3',
                'max:255',
                'regex:/^[\p{L}\s\'-]+$/u'
            ],
            'username' => [
                'required',
                'string',
                'min:3',
                'max:255',
                'regex:/^[a-zA-Z0-9._-]+$/',
                'regex:/^(?!.*[._-]{2})/',
                'unique:users',
                new ReservedUsername(),
            ],
            'email' => [
                'required',
                'string',
                'email:rfc,dns',
                'max:255',
                'unique:users'
            ],
            'password' => [
                'required',
                'string',
                Password::min(12)
                        ->mixedCase()
                        ->numbers()
                        ->symbols()
            ]
        ], $messages);

        if ($validator->fails()) {

            $this->info('Admin creation failed. See errors below:');

            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return 1; // Returning an error code.
        }
 
        User::create([
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'Admin',
            'email_verified_at' => now(),
        ]);

        $this->info('Admin user created successfully!');

        return 0; // Returning a success code.

    }

}