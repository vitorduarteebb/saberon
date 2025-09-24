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
            // Configurações de oferta
            $table->string('url_oferta')->nullable()->after('publicar_tudo');
            $table->string('entrega_esperada')->nullable()->after('url_oferta');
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
            $table->dropColumn(['url_oferta', 'entrega_esperada']);
        });
    }
};