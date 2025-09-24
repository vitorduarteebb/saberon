<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SyncVitrinesToDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vitrines:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sincronizar vitrines da sessão para o banco MySQL';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Sincronizando vitrines da sessão para o banco MySQL...');
        
        // Simular dados de vitrines que estariam na sessão
        $vitrinesFromSession = [
            [
                'id' => 3,
                'name' => 'testes',
                'status' => 'published',
                'products' => [
                    [
                        'id' => 1,
                        'name' => 'Produto Teste 1',
                        'type' => 'Curso',
                        'content_count' => 5,
                        'status' => 'published'
                    ],
                    [
                        'id' => 2,
                        'name' => 'Produto Teste 2',
                        'type' => 'Curso',
                        'content_count' => 3,
                        'status' => 'published'
                    ]
                ]
            ]
        ];
        
        foreach ($vitrinesFromSession as $vitrine) {
            // Inserir vitrine
            $vitrineId = DB::table('vitrines')->insertGetId([
                'name' => $vitrine['name'],
                'status' => $vitrine['status'],
                'position' => 3,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            $this->info("Vitrine '{$vitrine['name']}' criada com ID: {$vitrineId}");
            
            // Inserir produtos da vitrine
            foreach ($vitrine['products'] as $product) {
                $productId = DB::table('vitrine_produtos')->insertGetId([
                    'vitrine_id' => $vitrineId,
                    'produto_nome' => $product['name'],
                    'produto_tipo' => $product['type'],
                    'conteudos_count' => $product['content_count'],
                    'status' => $product['status'],
                    'position' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                
                $this->info("  - Produto '{$product['name']}' criado com ID: {$productId}");
            }
        }
        
        $this->info('Sincronização concluída!');
        return Command::SUCCESS;
    }
}
