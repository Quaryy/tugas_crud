<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            // Tambahkan kolom bio setelah id (jika user_id tidak ada)
            if (!Schema::hasColumn('profiles', 'bio')) {
                $table->string('bio')->nullable()->after('id');
            }

            // Tambahkan kolom umur setelah bio
            if (!Schema::hasColumn('profiles', 'umur')) {
                $table->integer('umur')->nullable()->after('bio');
            }
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            if (Schema::hasColumn('profiles', 'bio')) {
                $table->dropColumn('bio');
            }
            if (Schema::hasColumn('profiles', 'umur')) {
                $table->dropColumn('umur');
            }
        });
    }
};
