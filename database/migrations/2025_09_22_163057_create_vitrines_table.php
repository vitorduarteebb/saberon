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
        Schema::create('vitrines', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // compat com views Laravel
            $table->string('nome')->nullable(); // compat com legado
            $table->enum('status', ['published','draft','unlisted','hidden'])->default('draft');
            $table->integer('position')->default(0); // compat com Laravel
            $table->integer('ordem')->default(0); // compat com legado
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
        Schema::dropIfExists('vitrines');
    }
};
