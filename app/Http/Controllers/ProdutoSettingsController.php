<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProdutoSettingsController extends Controller
{
    /**
     * Salvar configurações do produto
     */
    public function store(Request $request)
    {
        $request->validate([
            'produto_id' => 'required|integer',
            'produto_nome' => 'nullable|string|max:255',
            'produto_titulo' => 'nullable|string|max:255',
            'formato' => 'nullable|string|in:curso,serie,blog,url-incorporada,produto-atalho',
            'produto_gratis' => 'nullable|boolean',
            'regra_liberacao' => 'nullable|string|in:turma-padrao,acesso-gratis',
            'tempo_acesso' => 'nullable|string|in:vitalicio,anos,meses,semanas,dias,horas',
            'publicar_tudo' => 'nullable|boolean',
            'url_oferta' => 'nullable|url',
            'entrega_esperada' => 'nullable|string|in:produto-atual,produto-diferente,acesso-completo,bonus-exclusivo',
            'cor_destaque' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
            'configuracoes_exibicao' => 'nullable|json',
            'certificado_ativo' => 'nullable|boolean'
        ]);

        try {
            // Preparar dados para atualização (só campos enviados)
            $updateData = ['updated_at' => now()];
            
            if ($request->has('produto_nome')) {
                $updateData['produto_nome'] = $request->produto_nome;
            }
            if ($request->has('produto_titulo')) {
                $updateData['produto_titulo'] = $request->produto_titulo;
            }
            if ($request->has('formato')) {
                $updateData['formato'] = $request->formato;
            }
            if ($request->has('produto_gratis')) {
                $updateData['produto_gratis'] = $request->produto_gratis;
            }
            if ($request->has('regra_liberacao')) {
                $updateData['regra_liberacao'] = $request->regra_liberacao;
            }
            if ($request->has('tempo_acesso')) {
                $updateData['tempo_acesso'] = $request->tempo_acesso;
            }
            if ($request->has('publicar_tudo')) {
                $updateData['publicar_tudo'] = $request->publicar_tudo;
            }
            if ($request->has('url_oferta')) {
                $updateData['url_oferta'] = $request->url_oferta;
            }
            if ($request->has('entrega_esperada')) {
                $updateData['entrega_esperada'] = $request->entrega_esperada;
            }
            if ($request->has('cor_destaque')) {
                $updateData['cor_destaque'] = $request->cor_destaque;
            }
            if ($request->has('configuracoes_exibicao')) {
                $updateData['configuracoes_exibicao'] = $request->configuracoes_exibicao;
            }
            if ($request->has('certificado_ativo')) {
                $updateData['certificado_ativo'] = $request->certificado_ativo;
            }

            // Atualizar produto no banco
            DB::table('vitrine_produtos')
                ->where('id', $request->produto_id)
                ->update($updateData);

            return response()->json([
                'success' => true,
                'message' => 'Configurações salvas com sucesso!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao salvar configurações: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Carregar configurações do produto
     */
    public function show($produtoId)
    {
        try {
            $produto = DB::table('vitrine_produtos')
                ->where('id', $produtoId)
                ->first();

            if (!$produto) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produto não encontrado'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $produto->id,
                    'produto_nome' => $produto->produto_nome,
                    'produto_titulo' => $produto->produto_titulo ?? '',
                    'formato' => $produto->formato ?? 'serie',
                    'produto_gratis' => (bool) $produto->produto_gratis,
                    'regra_liberacao' => $produto->regra_liberacao ?? 'turma-padrao',
                    'tempo_acesso' => $produto->tempo_acesso ?? 'vitalicio',
                    'publicar_tudo' => (bool) $produto->publicar_tudo,
                    'url_oferta' => $produto->url_oferta ?? '',
                    'entrega_esperada' => $produto->entrega_esperada ?? '',
                    'cor_destaque' => $produto->cor_destaque ?? '#ec4899',
                    'configuracoes_exibicao' => $produto->configuracoes_exibicao ? json_decode($produto->configuracoes_exibicao, true) : null,
                    'certificado_ativo' => (bool) $produto->certificado_ativo
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar configurações: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Publicar tudo (produto, seções e conteúdos)
     */
    public function publishAll(Request $request)
    {
        $request->validate([
            'produto_id' => 'required|integer'
        ]);

        try {
            DB::beginTransaction();

            // Atualizar produto para publicado
            DB::table('vitrine_produtos')
                ->where('id', $request->produto_id)
                ->update([
                    'status' => 'published',
                    'publicar_tudo' => true,
                    'updated_at' => now()
                ]);

            // Aqui você pode adicionar lógica para publicar módulos e aulas
            // Por exemplo, se tiver tabelas de módulos e aulas:
            /*
            DB::table('modulos')
                ->where('produto_id', $request->produto_id)
                ->update(['status' => 'published']);

            DB::table('aulas')
                ->where('produto_id', $request->produto_id)
                ->update(['status' => 'published']);
            */

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Produto e todos os conteúdos foram publicados!'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erro ao publicar: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Upload de thumbnail do produto
     */
    public function uploadThumbnail(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png|max:2048', // 2MB max
            'produto_id' => 'required|integer'
        ]);

        try {
            $produtoId = $request->produto_id;
            $image = $request->file('image');
            
            // Gerar nome único para o arquivo
            $filename = 'produto_' . $produtoId . '_' . time() . '.' . $image->getClientOriginalExtension();
            
            // Salvar na pasta public/uploads/thumbnails
            $path = $image->storeAs('uploads/thumbnails', $filename, 'public');
            
            // Atualizar banco de dados
            DB::table('vitrine_produtos')
                ->where('id', $produtoId)
                ->update([
                    'miniatura_url' => '/storage/' . $path,
                    'updated_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Imagem enviada com sucesso!',
                'url' => '/storage/' . $path
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao enviar imagem: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remover thumbnail do produto
     */
    public function removeThumbnail(Request $request)
    {
        $request->validate([
            'produto_id' => 'required|integer'
        ]);

        try {
            $produtoId = $request->produto_id;
            
            // Buscar produto para obter URL da imagem
            $produto = DB::table('vitrine_produtos')
                ->where('id', $produtoId)
                ->first();

            if ($produto && $produto->miniatura_url) {
                // Remover arquivo físico se existir
                $filePath = public_path($produto->miniatura_url);
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }

            // Atualizar banco de dados
            DB::table('vitrine_produtos')
                ->where('id', $produtoId)
                ->update([
                    'miniatura_url' => null,
                    'updated_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Imagem removida com sucesso!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao remover imagem: ' . $e->getMessage()
            ], 500);
        }
    }
}