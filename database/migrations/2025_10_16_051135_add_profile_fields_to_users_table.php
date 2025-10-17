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
        Schema::table('users', function (Blueprint $table) {
            $table->string('foto')->nullable();
            $table->string('jenis_kelamin')->nullable();
            $table->string('nip')->nullable(); // kalau guru/admin
            $table->string('nis')->nullable(); // kalau siswa
            $table->string('telepon')->nullable();
            $table->text('alamat')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['foto', 'jenis_kelamin', 'nip', 'nis', 'telepon', 'alamat']);
        });
    }
};
