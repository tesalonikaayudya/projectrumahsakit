<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('ruangans', function (Blueprint $table) {
            $table->id();
            $table->string('kodeRuangan')->unique();
            $table->string('namaRuangan');
            $table->integer('dayaTampung');
            $table->string('lokasi');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('ruangans');
    }
};
