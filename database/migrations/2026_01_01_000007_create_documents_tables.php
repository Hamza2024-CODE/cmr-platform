<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->foreignId('application_id')->constrained('applications')->restrictOnDelete();
            $table->enum('document_type', [
                'national_id',
                'birth_certificate',
                'school_certificate',
                'diploma',
                'photo',
                'other'
            ])->index();
            $table->enum('status', ['pending', 'quarantine', 'approved', 'rejected'])->default('pending')->index();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();

            $table->index(['application_id', 'document_type']);
        });

        Schema::create('document_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained('documents')->restrictOnDelete();
            $table->string('storage_disk', 30)->default('private');
            $table->text('storage_path');
            $table->string('original_name', 255);
            $table->string('detected_mime', 100);
            $table->unsignedBigInteger('size_bytes');
            $table->char('sha256_hash', 64)->index();
            $table->unsignedTinyInteger('version')->default(1);
            $table->enum('scan_status', ['pending', 'clean', 'infected', 'failed'])->default('pending')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_versions');
        Schema::dropIfExists('documents');
    }
};
