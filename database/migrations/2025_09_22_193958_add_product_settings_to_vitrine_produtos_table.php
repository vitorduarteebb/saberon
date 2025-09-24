<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('vitrine_produtos', function (Blueprint $table) {
            // Configurações básicas
            $table->string('produto_titulo')->nullable()->after('produto_nome');
            $table->string('formato')->default('serie')->after('produto_titulo');
            
            // Configurações de acesso
            $table->boolean('produto_gratis')->default(false)->after('formato');
            $table->string('regra_liberacao')->default('turma-padrao')->after('produto_gratis');
            $table->string('tempo_acesso')->default('vitalicio')->after('regra_liberacao');
            
            // Configurações de publicação
            $table->boolean('publicar_tudo')->default(false)->after('tempo_acesso');
            
            // Configurações de oferta
            $table->string('url_oferta')->nullable()->after('publicar_tudo');
            $table->string('entrega_esperada')->nullable()->after('url_oferta');
            
            // Configurações de exibição (JSON)
            $table->json('configuracoes_exibicao')->nullable()->after('entrega_esperada');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('vitrine_produtos', function (Blueprint $table) {
            $table->dropColumn([
                'produto_titulo',
                'formato',
                'produto_gratis',
                'regra_liberacao',
                'tempo_acesso',
                'publicar_tudo',
                'url_oferta',
                'entrega_esperada',
                'configuracoes_exibicao'
            ]);
        });
    }
};
