<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('entry_media', function (Blueprint $table) {
        $table->id();
        $table->foreignId('entry_id')->constrained()->onDelete('cascade');
        $table->string('image_path');
        $table->string('media_type', 10)->default('image');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entry_media');
    }
};
