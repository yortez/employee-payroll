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
        Schema::create('dtr_payrolls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_id')->constrained()->onDelete('cascade');
            $table->date('date')->nullable();
            $table->string('shift')->nullable();

            $table->date('time_in')->nullable();
            $table->date('time_out_break')->nullable();
            $table->date('time_in_break')->nullable();
            $table->date('time_out')->nullable();
            $table->decimal('hours', 8, 2)->nullable();
            $table->decimal('break_hours', 8, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dtr_payrolls');
    }
};
