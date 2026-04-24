<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Change enum to string to allow new values
        DB::statement("ALTER TABLE leads MODIFY COLUMN status VARCHAR(50) DEFAULT 'nuevo'");

        // Migrate existing status values
        DB::table('leads')->where('status', 'en_proceso')->update(['status' => 'en_tramite']);
        DB::table('leads')->where('status', 'cerrado')->update(['status' => 'venta_cerrada']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert status values
        DB::table('leads')->where('status', 'en_tramite')->update(['status' => 'en_proceso']);
        DB::table('leads')->where('status', 'venta_cerrada')->update(['status' => 'cerrado']);
        DB::table('leads')->whereIn('status', ['esperando_factura', 'comparativa_lista'])->update(['status' => 'aceptado']);

        // Change back to enum
        DB::statement("ALTER TABLE leads MODIFY COLUMN status ENUM('nuevo', 'aceptado', 'en_proceso', 'cerrado', 'perdido') DEFAULT 'nuevo'");
    }
};
