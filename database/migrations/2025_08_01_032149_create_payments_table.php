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
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->string('external_id')->unique();
        $table->string('email');
        $table->string('kelas_id');
        $table->string('judul_kelas');
        $table->integer('amount');
        $table->string('invoice_url');
        $table->string('status')->default('PENDING'); // PENDING, PAID, FAILED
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
        Schema::dropIfExists('payments');
    }
    
};
