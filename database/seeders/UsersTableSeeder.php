<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Henry',
            'email' => 'henry1603@gmail.com',
            'email_verified_at' => now(),
            'password' => bcrypt('12345678'),
            'cedula' => '0943606459',
            'address' => 'Av. Universitaria',
            'phone' => '0974738679',
            'role' => 'admin',
        ]);
        User::create([
            'name' => 'Paciente1',
            'email' => 'paciente1@gmail.com',
            'email_verified_at' => now(),
            'password' => bcrypt('12345678'),
            'cedula' => '0943606459',
            'address' => 'Av. Universitaria',
            'phone' => '0974738679',
            'role' => 'paciente',
        ]);
        User::create([
            'name' => 'Medico1',
            'email' => 'medico1@gmail.com',
            'email_verified_at' => now(),
            'password' => bcrypt('12345678'),
            'cedula' => '0943606459',
            'address' => 'Av. Universitaria',
            'phone' => '0974738679',
            'role' => 'doctor',
        ]);

        User::factory()
            ->count(20)
            ->state(['role' => 'paciente'])
            ->create();
    }
}
