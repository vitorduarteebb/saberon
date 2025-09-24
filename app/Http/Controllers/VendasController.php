<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VendasController extends Controller
{
    /**
     * Show sales page
     */
    public function index(Request $request)
    {
        // Normaliza a aba (evita array vindo da query causar erros)
        $rawTab = $request->query('tab', 'latest');
        $tab = is_string($rawTab) ? $rawTab : 'latest';
        if (!in_array($tab, ['latest', 'queue', 'error'], true)) {
            $tab = 'latest';
        }

        // Exemplo de dados (substituir por consulta real quando houver tabela)
        $communications = [
            [
                'id' => '61132612',
                'user' => [
                    'name' => 'Bruno',
                    'email' => 'agencia.uxprime@gmail.com',
                    'phone' => '093.960.119-24',
                    'avatar' => 'Y'
                ],
                'status' => 'Processado', // Latest
                'transaction_id' => 'TPP193D2002TEV19SRK_43042',
                'approval' => 'APROVADO',
                'date' => '20/02/2024 às 14:36',
                'secondary_date' => '21/02/2024 às 16:14'
            ],
            [
                'id' => '61128953', // Error example
                'user' => [
                    'name' => 'Nome do Cliente Aqui',
                    'email' => 'email@docliente.com.br',
                    'phone' => '999.999.999-99',
                    'avatar' => 'N'
                ],
                'status' => 'Erro',
                'transaction_id' => 'TPCMA21351102N0999965214CAK',
                'approval' => 'APROVADO',
                'date' => '20/02/2024 às 13:27',
                'secondary_date' => '21/02/2024 às 15:30'
            ],
            [
                'id' => '61118113', // Queue example
                'user' => [
                    'name' => 'VANESSA DO NASCIMENTO DE JESUS CRUZ',
                    'email' => 'enf.vcruz@gmail.com',
                    'phone' => '022.987.035-07',
                    'avatar' => 'V'
                ],
                'status' => 'Na Fila',
                'transaction_id' => 'TPWAIT123456789',
                'approval' => 'AGUARDANDO',
                'date' => '20/02/2024 às 10:58',
                'secondary_date' => '20/02/2024 às 11:15'
            ],
            [
                'id' => '2439299',
                'user' => [
                    'name' => 'Cliente Antigo',
                    'email' => 'cliente@antigo.com',
                    'phone' => '011.123.456-78',
                    'avatar' => '🍉'
                ],
                'status' => 'Processado',
                'transaction_id' => 'TPOLD123456789',
                'approval' => 'APROVADO',
                'date' => '30/01/2022 às 22:37',
                'secondary_date' => '31/01/2022 às 09:15'
            ]
        ];

        // Split por abas
        $latest = array_values(array_filter($communications, fn($c) => $c['status'] === 'Processado'));
        $queue  = array_values(array_filter($communications, fn($c) => $c['status'] === 'Na Fila'));
        $error  = array_values(array_filter($communications, fn($c) => $c['status'] === 'Erro'));

        // Evitar edge de tipos do PHP 8.2: usar if/elseif em vez de match
        $list = $latest;
        if ($tab === 'queue') {
            $list = $queue;
        } elseif ($tab === 'error') {
            $list = $error;
        }

        $errorCount = count($error);

        return view('admin.vendas', [
            'communications' => $list,
            'tab' => $tab,
            'errorCount' => $errorCount
        ]);
    }
}
