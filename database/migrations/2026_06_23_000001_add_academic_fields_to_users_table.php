<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('student_number', 32)->nullable()->unique()->after('name');
            $table->string('phone', 32)->nullable()->after('email');
            $table->string('role', 32)->default('student')->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['student_number']);
            $table->dropColumn(['student_number', 'phone', 'role']);
        });
    }
};
