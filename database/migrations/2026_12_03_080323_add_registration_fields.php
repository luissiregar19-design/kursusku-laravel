<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->string('username')->nullable()->unique();
            $table->string('password')->nullable();
            $table->string('photo')->nullable();
        });

        if (!Schema::hasColumn('courses', 'status')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->string('status')->default('open');
            });
        }
    }

    public function down(): void
    {
        
    }
};