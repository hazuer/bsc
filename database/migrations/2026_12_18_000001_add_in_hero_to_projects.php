<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->boolean('in_hero')->default(false)->after('is_featured');
        });

        // Hasta ahora el hero mostraba los destacados: se conservan los mismos.
        DB::table('projects')->where('is_featured', true)->update(['in_hero' => true]);
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn('in_hero');
        });
    }
};
