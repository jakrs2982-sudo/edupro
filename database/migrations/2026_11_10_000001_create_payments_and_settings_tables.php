<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // সাইটের সেটিংস (bKash/Nagad নম্বর ইত্যাদি)
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // শিক্ষার্থীর জমা দেওয়া পেমেন্ট
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('method');                    // bkash | nagad | rocket
            $table->string('sender_number');
            $table->string('trx_id')->unique();
            $table->decimal('amount', 10, 2);
            $table->string('status')->default('pending'); // pending | approved | rejected
            $table->string('admin_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('settings');
    }
};
