<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();

            // Foreign key ke tabel 'pengguna'
            $table->foreignId('pengguna_id')->constrained('pengguna')->onDelete('cascade');

            $table->string('bio')->nullable();
            $table->integer('umur')->nullable();
            $table->string('alamat')->nullable();
            $table->string('no_hp', 20)->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('profiles');
    }
};
