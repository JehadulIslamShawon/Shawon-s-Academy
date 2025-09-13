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

    Schema::create('contents', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('module_title_id');
        $table->string('content_title');
        $table->text('content_description')->nullable();

        $table->string('pdf')->nullable();
        $table->string('word')->nullable();
        $table->string('video')->nullable();

        $table->timestamps();

        // Foreign key (assuming you have modules table)
        $table->foreign('module_title_id')->references('id')->on('modules')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contents');
    }
};
