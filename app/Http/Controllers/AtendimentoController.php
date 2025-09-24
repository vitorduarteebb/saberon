<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AtendimentoController extends Controller
{
    /**
     * Show support page
     */
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'suporte');
        $department = $request->get('department', 'all');
        $status = $request->get('status', 'all');

        $tickets = [];
        $departments = [];

        return view('admin.atendimento', compact('tickets', 'departments', 'tab', 'department', 'status'));
    }
}
