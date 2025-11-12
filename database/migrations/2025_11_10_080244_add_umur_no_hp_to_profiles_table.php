<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('profiles', 'alamat')) {
                $table->string('alamat')->nullable();
            }
            if (!Schema::hasColumn('profiles', 'no_hp')) {
                $table->string('no_hp')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            if (Schema::hasColumn('profiles', 'alamat')) {
                $table->dropColumn('alamat');
            }
            if (Schema::hasColumn('profiles', 'no_hp')) {
                $table->dropColumn('no_hp');
            }
        });
    }
};
