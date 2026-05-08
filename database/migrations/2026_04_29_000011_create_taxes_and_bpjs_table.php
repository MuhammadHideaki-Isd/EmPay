<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('taxes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->decimal('rate', 5, 4)->comment('e.g. 0.0500 = 5%');
            $table->decimal('ptkp', 15, 2)->comment('Annual non-taxable income (PTKP)');
            $table->boolean('is_active')->default(true);
            $table->date('effective_date');
            $table->timestamps();
        });

        Schema::create('bpjs_configurations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->enum('type', [
                'kesehatan_employee',
                'kesehatan_employer',
                'jht_employee',
                'jht_employer',
                'jkk',
                'jkm',
            ]);
            $table->decimal('rate', 5, 4)->comment('e.g. 0.0100 = 1%');
            $table->decimal('max_salary_cap', 15, 2)->nullable()->comment('Salary cap for calculation');
            $table->boolean('is_active')->default(true);
            $table->date('effective_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bpjs_configurations');
        Schema::dropIfExists('taxes');
    }
};
