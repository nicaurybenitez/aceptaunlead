<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('leads')->where('status', 'aceptado_en_tramite')->update(['status' => 'aceptado']);
    }

    public function down(): void
    {
        DB::table('leads')->whereIn('status', ['aceptado', 'en_tramite'])->update(['status' => 'aceptado_en_tramite']);
    }
};
