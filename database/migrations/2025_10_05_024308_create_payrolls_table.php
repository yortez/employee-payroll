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
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->date('from');
            $table->date('to');
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 8, 2);
            $table->date('release_date')->nullable();
            $table->decimal('total_overtime', 8, 2)->default(0.00);
            $table->decimal('base_pay', 8, 2)->default(0.00);
            $table->decimal('overtime_pay', 8, 2)->default(0.00);
            $table->decimal('total_hours', 8, 2)->nullable();
            $table->decimal('holiday_pay', 8, 2)->default(0.00);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};
