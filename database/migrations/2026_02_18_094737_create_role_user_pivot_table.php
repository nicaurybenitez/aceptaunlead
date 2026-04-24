<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('role_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('role', ['junior', 'senior', 'admin']);
            $table->timestamps();

            $table->unique(['user_id', 'role']);
        });

        // Migrate existing roles from users.role column
        $users = DB::table('users')->select('id', 'role')->get();
        foreach ($users as $user) {
            DB::table('role_user')->insert([
                'user_id' => $user->id,
                'role' => $user->role,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Drop the role column from users
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }

    public function down(): void
    {
        // Re-add role column
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['junior', 'senior', 'admin'])->default('junior')->after('dni');
        });

        // Migrate back: pick first role from pivot
        $pivotRoles = DB::table('role_user')
            ->select('user_id', DB::raw('MIN(role) as role'))
            ->groupBy('user_id')
            ->get();

        foreach ($pivotRoles as $pr) {
            DB::table('users')->where('id', $pr->user_id)->update(['role' => $pr->role]);
        }

        Schema::dropIfExists('role_user');
    }
};
