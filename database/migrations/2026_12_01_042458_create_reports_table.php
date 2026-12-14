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
        Schema::create('reports', function (Blueprint $table): void {
            $table->id();
            $table->string('tracking_token', 24)->unique();
            $table->string('category', 32)->index();
            $table->string('platform_source', 32)->index();
            $table->string('target_raw_hash', 64)->unique();
            $table->string('target_normalized', 255)->index();
            $table->string('target_defanged', 255);
            $table->string('payment_channel', 64)->nullable()->index();
            $table->string('account_holder_name', 120)->nullable();
            $table->string('modus_classification', 100)->nullable();
            $table->text('description');
            $table->text('reporter_contact_encrypted')->nullable();
            $table->unsignedInteger('report_count')->default(1)->index();
            $table->unsignedTinyInteger('severity_score')->default(40)->index();
            $table->string('severity_level', 16)->default('medium')->index();
            $table->string('status', 32)->default('received')->index();
            $table->string('target_authority', 64)->nullable()->index();
            $table->text('official_resolution_note')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('forwarded_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
