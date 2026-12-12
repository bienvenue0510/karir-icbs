<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_sync_batches', function (Blueprint $table) {
            $table->id();
            $table->string('sync_id', 64);
            $table->unsignedInteger('batch_index');
            $table->unsignedInteger('total_batches');
            $table->json('employees');
            $table->timestamp('applied_at')->nullable();
            $table->json('result')->nullable();
            $table->timestamps();

            $table->unique(
                ['sync_id', 'batch_index'],
                'employee_sync_batches_sync_batch_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_sync_batches');
    }
};
