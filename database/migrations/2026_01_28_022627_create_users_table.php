<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('email', 45)->unique();
            $table->string('password');
            $table->string('name', 45);
            $table->string('nis', 45)->nullable();   // Nullable karena admin tidak punya NIS
            $table->string('kelas', 45)->nullable(); // Nullable karena admin tidak punya Kelas
            $table->tinyInteger('is_admin')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
