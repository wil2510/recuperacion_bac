<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ejemplar_usuarios', function (Blueprint $table) {
            $table->foreignId('usuario_id')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->foreignId('ejemplar_id')->nullable()->constrained('ejemplars')->nullOnDelete();
            $table->date('fecha')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('ejemplar_usuarios', function (Blueprint $table) {
            $table->dropConstrainedForeignId('usuario_id');
            $table->dropConstrainedForeignId('ejemplar_id');
            $table->dropColumn('fecha');
        });
    }
};
