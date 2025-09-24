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
            // Configurações legais
            $table->text('termo_aceite')->nullable()->after('entrega_esperada');
            $table->boolean('exigir_termo_aceite')->default(false)->after('termo_aceite');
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
            $table->dropColumn(['termo_aceite', 'exigir_termo_aceite']);
        });
    }
};