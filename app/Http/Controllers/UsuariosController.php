<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UsuariosController extends Controller
{
    /**
     * Show users page
     */
    public function index(Request $request)
    {
        // Dados simulados para evitar problemas com paginação
        $users = collect([
            (object) [
                'id' => 1,
                'name' => 'Administrador',
                'email' => 'admin@saberon.com',
                'role' => 'admin',
                'role_display' => 'Administrador',
                'created_at' => now(),
            ],
            (object) [
                'id' => 2,
                'name' => 'Aluno Teste',
                'email' => 'aluno@saberon.com',
                'role' => 'aluno',
                'role_display' => 'Aluno',
                'created_at' => now(),
            ],
            (object) [
                'id' => 3,
                'name' => 'Revendedor Teste',
                'email' => 'revendedor@saberon.com',
                'role' => 'revendedor',
                'role_display' => 'Revendedor',
                'created_at' => now(),
            ]
        ]);

        $totalUsers = 3;
        $search = $request->get('search', '');
        $filter = $request->get('filter', 'all');
        $sort = $request->get('sort', 'latest');

        return view('admin.usuarios', compact('users', 'totalUsers', 'search', 'filter', 'sort'));
    }

    /**
     * Show user profile
     */
    public function show(User $user)
    {
        $compras = [
            [
                'id' => '55539256',
                'name' => 'Combo Top - Saber On',
                'valid_until' => '12 de Setembro às 08'
            ]
        ];

        return view('admin.usuario-profile', compact('user', 'compras'));
    }

    /**
     * Create new user
     */
    public function create()
    {
        return view('admin.usuario-create');
    }

    /**
     * Store new user
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,aluno,revendedor',
            'phone' => 'nullable|string|max:20',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
        ]);

        return redirect()->route('usuarios.index')->with('success', 'Usuário criado com sucesso!');
    }
}
