<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('member_id');
            $table->dateTime('timestamp');
            $table->string('status');
            $table->string('method');
            $table->string('scan_type')->nullable();
            $table->unsignedBigInteger('verified_by_user_id')->nullable();
            $table->timestamps();

            $table->index(['member_id', 'timestamp']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_records');
    }
};
