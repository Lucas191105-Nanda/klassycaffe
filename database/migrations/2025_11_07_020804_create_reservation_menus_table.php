<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reservation_menus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')
                  ->constrained()
                  ->onDelete('cascade'); // hapus otomatis kalau reservation dihapus
            $table->foreignId('food_id')
                  ->constrained('food')
                  ->onDelete('cascade'); // sesuaikan nama tabel makananmu
            $table->integer('quantity');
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
        Schema::dropIfExists('reservation_menus');
    }
};
