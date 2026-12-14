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
        Schema::create('report_documents', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('report_id')->constrained('reports')->cascadeOnDelete();
            $table->string('document_category', 40)->index();
            $table->string('document_title', 150)->nullable();
            $table->string('original_filename', 255);
            $table->string('stored_path', 255);
            $table->string('mime_type', 120);
            $table->unsignedBigInteger('file_size');
            $table->string('sha256_hash', 64);
            $table->boolean('exif_stripped')->default(false);
            $table->string('uploaded_by_role', 20)->default('reporter')->index();
            $table->foreignId('uploaded_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_public')->default(false)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_documents');
    }
};
