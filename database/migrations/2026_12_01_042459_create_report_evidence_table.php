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
        Schema::create('report_evidences', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('report_id')->constrained('reports')->cascadeOnDelete();
            $table->string('file_path', 255);
            $table->string('original_filename', 255);
            $table->string('mime_type', 64);
            $table->unsignedInteger('file_size');
            $table->string('sha256_hash', 64);
            $table->boolean('exif_stripped')->default(true);
            $table->string('exif_metadata_summary', 255)->nullable();
            $table->text('submitted_note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_evidences');
    }
};
