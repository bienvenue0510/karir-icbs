<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            $table->string('bagian')
                ->nullable()
                ->after('formasi');

            $table->date('opened_at')
                ->nullable()
                ->after('deskripsi');

            $table->date('closed_at')
                ->nullable()
                ->after('opened_at');
        });

        DB::table('job_postings')
            ->whereNotNull('bidang_studi')
            ->update([
                'bagian' => DB::raw('bidang_studi'),
            ]);
    }

    public function down(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            $table->dropColumn([
                'bagian',
                'opened_at',
                'closed_at',
            ]);
        });
    }
};