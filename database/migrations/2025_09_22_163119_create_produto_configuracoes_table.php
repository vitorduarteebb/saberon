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
        Schema::create('produto_configuracoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produto_id')->constrained('vitrine_produtos')->onDelete('cascade');
            $table->string('miniatura_url')->nullable();
            $table->string('cor_destaque', 7)->default('#ff6b9d');
            $table->boolean('ocultar_barra_secoes')->default(false);
            $table->boolean('exibir_progresso')->default(true);
            $table->boolean('exibir_indices')->default(true);
            $table->boolean('exibir_modulos_reduzida')->default(false);
            $table->boolean('marcar_como_visto')->default(false);
            $table->boolean('ativar_visto')->default(false);
            $table->boolean('ocultar_apos_progresso')->default(false);
            $table->integer('tempo_progresso')->default(30);
            $table->string('navegacao', 50)->default('tipo');
            $table->boolean('exibir_titulo')->default(true);
            $table->string('proximo_produto_texto', 255)->nullable();
            $table->unsignedBigInteger('proximo_produto_id')->nullable();
            $table->string('plural_conteudos', 50)->default('aulas');
            $table->string('singular_conteudos', 50)->default('aula');
            $table->boolean('modo_teatro')->default(false);
            $table->boolean('video_destaque')->default(false);
            $table->string('layout', 50)->default('');
            $table->string('formato', 50)->default('');
            $table->boolean('carrossel_modulos')->default(false);
            $table->boolean('exibir_titulos')->default(true);
            $table->string('formato_miniatura', 50)->default('automatico');
            $table->boolean('ativar_banner')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('produto_configuracoes');
    }
};
