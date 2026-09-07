<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\Avatar;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'admin@shafiesta.edu'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('password'),
            ]
        );

        if (! $user->photo) {
            $user->update(['photo' => Avatar::make($user->name, 1, 256)]);
        }

        $this->command?->info('✔ Admin ready → admin@shafiesta.edu / password');
    }
}
