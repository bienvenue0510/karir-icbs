<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')
                ->nullable()
                ->constrained('employees')
                ->nullOnDelete();

            // Identitas pegawai
            $table->string('employee_name');
            $table->string('gender')->nullable();
            $table->string('job_group')->nullable();
            $table->string('assigned_complex')->nullable();
            $table->string('nipic')->nullable();

            // Jawaban asesmen
            $table->string('will_continue_working');
            $table->text('reason_not_continuing')->nullable();

            $table->string('will_continue_study');
            $table->text('study_details')->nullable();

            $table->string('will_apply_elsewhere');
            $table->text('application_details')->nullable();

            // Pernyataan
            $table->boolean('data_confirmed')->default(false);
            $table->boolean('data_declaration_agreed')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_assessments');
    }
};