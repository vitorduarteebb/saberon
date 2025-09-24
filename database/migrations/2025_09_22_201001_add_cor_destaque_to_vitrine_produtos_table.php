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
            // Cor de destaque para exibição
            $table->string('cor_destaque', 7)->default('#ec4899')->after('exigir_termo_aceite');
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
            $table->dropColumn('cor_destaque');
        });
    }
};