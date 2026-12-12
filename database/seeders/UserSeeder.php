<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Professeur Test', 'email' => 'prof@est.ma', 'role' => 'professeur'],
            ['name' => 'Aya Benali', 'email' => 'aya.benali@est.ma', 'role' => 'etudiant'],
            ['name' => 'Youssef Idrissi', 'email' => 'youssef.idrissi@est.ma', 'role' => 'etudiant'],
            ['name' => 'Salma Fassi', 'email' => 'salma.fassi@est.ma', 'role' => 'etudiant'],
            ['name' => 'Omar Alaoui', 'email' => 'omar.alaoui@est.ma', 'role' => 'etudiant'],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => 'password',
                    'role' => $user['role'],
                ]
            );
        }
    }
}
