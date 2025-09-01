<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void {
        Schema::create('patients', function (Blueprint $t) {
            $t->id();
            $t->foreignId('hospital_id')->constrained('hospitals')->cascadeOnDelete();
            $t->string('name');    // Nama Pasien
            $t->string('address');
            $t->string('phone', 30)->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('patients'); }
};
