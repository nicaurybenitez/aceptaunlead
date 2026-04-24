<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Configuracion global de comisiones
        Schema::create('commission_settings', function (Blueprint $table) {
            $table->id();
            $table->decimal('junior_per_lead', 10, 2)->default(0); // Comision fija por lead creado
            $table->decimal('junior_per_closed', 10, 2)->default(0); // Comision por lead cerrado
            $table->decimal('junior_percentage', 5, 2)->default(0); // % del ticket estimado
            $table->decimal('senior_per_accepted', 10, 2)->default(0); // Comision por aceptar lead
            $table->decimal('senior_per_closed', 10, 2)->default(0); // Comision por cerrar lead
            $table->decimal('senior_percentage', 5, 2)->default(0); // % del ticket estimado
            $table->timestamps();
        });

        // Registro de comisiones ganadas
        Schema::create('commissions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->uuid('lead_id');
            $table->foreign('lead_id')->references('id')->on('leads')->onDelete('cascade');
            $table->enum('type', [
                'lead_created',      // Junior: creo el lead
                'lead_closed_junior', // Junior: su lead fue cerrado
                'lead_accepted',     // Senior: acepto el lead
                'lead_closed_senior', // Senior: cerro el lead
            ]);
            $table->decimal('amount', 10, 2);
            $table->text('description')->nullable();
            $table->enum('status', ['pending', 'approved', 'paid', 'cancelled'])->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commissions');
        Schema::dropIfExists('commission_settings');
    }
};
