<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type');
            $table->string('rfid_code')->unique();
            $table->string('qr_code')->unique();
            $table->string('phone')->nullable();
            $table->unsignedBigInteger('class_id')->nullable();
            $table->string('teacher_role')->nullable();
            $table->string('gender', 1);
            $table->string('nisn')->nullable();
            $table->longText('photo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
