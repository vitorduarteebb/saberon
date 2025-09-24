<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Criar usuário admin
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@saberon.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        // Criar usuário aluno
        User::create([
            'name' => 'Aluno Teste',
            'email' => 'aluno@saberon.com',
            'password' => Hash::make('aluno123'),
            'role' => 'aluno',
            'status' => 'active',
        ]);

        // Criar usuário revendedor
        User::create([
            'name' => 'Revendedor Teste',
            'email' => 'revendedor@saberon.com',
            'password' => Hash::make('revendedor123'),
            'role' => 'revendedor',
            'status' => 'active',
        ]);
    }
}