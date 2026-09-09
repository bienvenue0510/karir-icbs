<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->string('drive_file_id')->nullable()->after('kesediaan_pembina_asrama');
            $table->text('drive_file_url')->nullable()->after('drive_file_id');
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn([
                'drive_file_id',
                'drive_file_url',
            ]);
        });
    }
};