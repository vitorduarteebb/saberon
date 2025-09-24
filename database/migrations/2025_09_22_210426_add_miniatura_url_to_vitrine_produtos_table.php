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
            // URL da miniatura do produto
            $table->string('miniatura_url')->nullable()->after('produto_tipo');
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
            $table->dropColumn('miniatura_url');
        });
    }
};