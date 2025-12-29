<?php

namespace Database\Seeders;

use App\Models\User;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{

    /**
     * Run the database seeds.
     */

    public function run(): void
    {

        $profilePicturePath = 'images/seeders/pictures/aurora-profile.png';

        // Creating an Admin User.

        User::create([
            'name' => 'Aurora Platform',
            'username' => 'aurora.platform',
            'email' => 'admin@aurora.com',
            'password' => Hash::make('password'),
            'profile_picture_path' => $profilePicturePath,
            'role' => 'Admin',
            'email_verified_at' => now()
        ]);

        // Creating Student Users.

        $team = [
            'Geovanna Pereira',
            'Kauan Souza',
            'Lucas Campos',
            'Samuel Resende',
            'Victor Oliveira',
            'Willian David',
        ];

        foreach ($team as $name) {

            // Generating a username and email from the name.
            
            $username = Str::slug($name, '.');
            $email = $username . '@aurora.com';

            // Creating student users.

            User::create([
                'name' => $name,
                'username' => $username,
                'email' => $email,
                'password' => Hash::make('password'),
                'profile_picture_path' => $profilePicturePath,
                'role' => 'Student',
                'email_verified_at' => now()
            ]);

        }

    }

}