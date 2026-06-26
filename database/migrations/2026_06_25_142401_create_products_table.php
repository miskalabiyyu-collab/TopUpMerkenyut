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
    Schema::create('products', function (Blueprint $table) {
        $table->id(); // kolom primary key
        $table->string('name'); // nama produk
        $table->text('description')->nullable(); // deskripsi produk, boleh kosong
        $table->decimal('price', 8, 2); // harga produk dengan 2 angka desimal
        $table->timestamps(); // kolom created_at dan updated_at
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
