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
        Schema::create('realtimes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ap_id');
            $table->string('status_ap');
            $table->decimal('latency');
            $table->timestamp('lastcheck');
            
            //relasi dengan tabel ap
            $table->foreign('ap_id')->references('id')->on('aps');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('realtimes');
    }
};
