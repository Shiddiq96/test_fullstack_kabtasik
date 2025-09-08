<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePegawaisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pegawais', function (Blueprint $table) {
            $table->id();
            $table->integer('nip');
            $table->string('nama_lengkap');
            $table->string('jenis_kelamin');
            $table->integer('jabatan_id');
            $table->integer('skpd_id');
            $table->integer('unit_kerja_id');
            $table->string('nama_pangkat');
            $table->string('nama_golongan');
            $table->string('alamat_lengkap');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pegawais');
    }
}
