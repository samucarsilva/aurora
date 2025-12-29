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
        Schema::create('aurora', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // Configuration Key.
            $table->text('value')->nullable(); // Configuration Value.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */

    public function down(): void
    {
        Schema::dropIfExists('aurora');
    }

};