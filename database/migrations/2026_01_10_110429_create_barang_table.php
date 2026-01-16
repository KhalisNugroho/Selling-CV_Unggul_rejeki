<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBarangTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('barang', function (Blueprint $table) {
            $table->bigIncrements('id_barang');
            $table->string('nama_barang', 150);
            $table->text('deskripsi_barang');
            $table->decimal('harga_barang', 15, 2);
            $table->string('gambar_barang', 255);
            $table->string('diskon', 5);
            $table->integer('stok_barang');
            $table->integer('terjual')->default(0);
            $table->string('keterangan_singkat', 25);
            $table->date('tanggal');
            $table->unsignedBigInteger('id_kategori_barang');
            $table->foreign('id_kategori_barang')->references('id_kategori_barang')->on('kategori_barang')->onDelete('cascade');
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
        Schema::dropIfExists('barang');
    }
}
