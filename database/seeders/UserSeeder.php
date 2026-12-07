<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Administrator UVERS',
                'email' => 'admin@uvers.ac.id',
                'role' => 'admin',
                'password' => config('seeding.users.admin_password'),
            ],
            [
                'name' => 'Setiawan, M.Kom.',
                'email' => 'Setiawan@uvers.ac.id',
                'role' => 'dosen',
                'password' => config('seeding.users.lecturer_password'),
            ],
            [
                'name' => 'Ricky Noviandri',
                'email' => 'rickynoviandri@uvers.ac.id',
                'role' => 'mahasiswa',
                'password' => config('seeding.users.student_password'),
            ],
        ];

        foreach ($users as $attributes) {
            $user = User::where('email', $attributes['email'])->first();

            if (! $user) {
                if (blank($attributes['password'])) {
                    continue;
                }

                $user = User::create($attributes);
            }

            if ($user->role !== $attributes['role']) {
                $user->role = $attributes['role'];
                $user->save();
            }
        }
    }
}