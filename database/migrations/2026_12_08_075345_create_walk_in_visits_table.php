<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('walk_in_visits', function (Blueprint $table): void {
            $table->id();
            $table->string('invoice_code', 30)->unique();
            $table->string('guest_name', 120);
            $table->string('phone', 25)->nullable();
            $table->string('gender', 20)->nullable();
            $table->unsignedInteger('amount');
            $table->string('payment_method', 20);
            $table->date('visit_date')->index();
            $table->timestamp('checked_in_at');
            $table->string('notes', 255)->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('walk_in_visits');
    }
};
