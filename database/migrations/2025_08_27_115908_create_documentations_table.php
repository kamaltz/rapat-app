<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('documentations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('presence_id');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('file')->nullable();
            $table->timestamps();

            $table->foreign('presence_id')->references('id')->on('presences')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documentations');
    }
};
