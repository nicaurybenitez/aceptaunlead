<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lead_notes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('lead_id');
            $table->foreign('lead_id')->references('id')->on('leads')->onDelete('cascade');
            $table->foreignId('author_id')->constrained('users')->onDelete('cascade');
            $table->enum('author_role', ['junior', 'senior', 'admin']);
            $table->text('content');
            $table->timestamp('created_at')->useCurrent();
            // Sin updated_at - las notas son inmutables
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lead_notes');
    }
};
