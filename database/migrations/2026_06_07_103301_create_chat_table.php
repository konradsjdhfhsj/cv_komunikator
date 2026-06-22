<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('chat', function (Blueprint $table) {
            $table->id();
            $table->string('adresat');
            $table->string('nadawca');
            $table->foreignId('id_nadawca')
                  ->constrained('osoby')
                  ->onDelete('cascade');
            $table->foreignId('id_adresat')
                  ->constrained('osoby')
                  ->onDelete('cascade');
            $table->string('wiadomosc');
            $table->string('avatar')->nullable();
            $table->timestamp('data')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chat');
    }
};
