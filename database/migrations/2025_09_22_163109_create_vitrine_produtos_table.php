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
        Schema::create('vitrine_produtos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vitrine_id')->constrained('vitrines')->onDelete('cascade');
            $table->unsignedBigInteger('produto_id')->nullable();
            $table->string('produto_nome');
            $table->string('produto_tipo')->nullable();
            $table->integer('conteudos_count')->default(0);
            $table->enum('status', ['published','draft','unlisted','hidden'])->default('published');
            $table->integer('position')->default(0);
            $table->integer('ordem')->default(0);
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
        Schema::dropIfExists('vitrine_produtos');
    }
};
