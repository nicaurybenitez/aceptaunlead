<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('company_name');
            $table->string('industry')->nullable();
            $table->string('city')->nullable();
            $table->string('contact_name');
            $table->string('contact_phone')->nullable();
            $table->string('contact_email')->nullable();
            $table->enum('status', ['nuevo', 'aceptado', 'en_proceso', 'cerrado', 'perdido'])->default('nuevo');
            $table->decimal('estimated_ticket', 12, 2)->nullable();
            $table->foreignId('junior_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('senior_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
