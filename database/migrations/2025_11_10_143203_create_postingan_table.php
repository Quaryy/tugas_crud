<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('postingan', function (Blueprint $table) {
            $table->id();
            // pastikan foreign key mengarah ke tabel 'profiles'
            $table->unsignedBigInteger('profile_id');
            $table->string('judul');
            $table->text('isi');
            $table->string('foto')->nullable();
            $table->timestamps();

            // definisikan foreign key dengan jelas
            $table->foreign('profile_id')
                  ->references('id')
                  ->on('profiles')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('postingan');
    }
};
