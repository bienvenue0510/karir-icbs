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
            $table->text('alamat_ktp')->after('jenis_kelamin');
            $table->string('kota_kabupaten_asal')->after('alamat_ktp');
            $table->text('alamat_saat_ini')->nullable()->after('kota_kabupaten_asal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn([
                'alamat_ktp',
                'kota_kabupaten_asal',
                'alamat_saat_ini',
            ]);
        });
    }
};