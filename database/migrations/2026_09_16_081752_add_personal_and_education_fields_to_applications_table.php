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
        Schema::table('applications', function (Blueprint $table) {
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->string('status_perkawinan')->nullable()->after('jenis_kelamin');

            $table->string('nama_institusi_pendidikan')
                ->nullable()
                ->after('pendidikan_terakhir');

            $table->string('program_studi_pendidikan')
                ->nullable()
                ->after('nama_institusi_pendidikan');

            $table->decimal('ipk', 3, 2)
                ->nullable()
                ->after('program_studi_pendidikan');

            $table->year('tahun_penerbitan_ijazah')
                ->nullable()
                ->after('ipk');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn([
                'tanggal_lahir',
                'status_perkawinan',
                'nama_institusi_pendidikan',
                'program_studi_pendidikan',
                'ipk',
                'tahun_penerbitan_ijazah',
            ]);
        });
    }
};