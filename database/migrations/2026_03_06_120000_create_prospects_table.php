<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prospects', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('setter_id')->constrained('users')->cascadeOnDelete();
            $table->string('company_name');
            $table->string('industry')->nullable();
            $table->string('city')->nullable();
            $table->string('contact_name');
            $table->string('contact_phone')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('status')->default('pendiente');
            $table->text('last_note')->nullable();
            $table->integer('call_attempts')->default(0);
            $table->timestamp('last_contacted_at')->nullable();
            $table->uuid('converted_lead_id')->nullable();
            $table->string('import_batch')->nullable();
            $table->timestamps();

            $table->index(['setter_id', 'status']);
            $table->index('import_batch');
        });

        Schema::create('prospect_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('prospect_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('action');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prospect_logs');
        Schema::dropIfExists('prospects');
    }
};
