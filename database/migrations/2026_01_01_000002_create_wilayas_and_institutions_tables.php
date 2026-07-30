<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wilayas', function (Blueprint $table) {
            $table->unsignedInteger('id')->primary()->comment('Wilaya Code 1-58');
            $table->char('code', 2)->unique();
            $table->string('name_ar', 100);
            $table->string('name_fr', 100);
            $table->boolean('active')->default(true)->index();
            $table->boolean('registration_open')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('specialites', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name_ar', 150);
            $table->string('name_fr', 150);
            $table->text('description')->nullable();
            $table->string('icon', 255)->nullable();
            $table->string('image', 255)->nullable();
            $table->unsignedSmallInteger('display_order')->default(0)->index();
            $table->unsignedTinyInteger('min_age')->default(15);
            $table->unsignedTinyInteger('max_age')->default(25);
            $table->unsignedInteger('max_seats')->default(0);
            $table->boolean('active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('institutions', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('wilaya_id');
            $table->foreign('wilaya_id')->references('id')->on('wilayas')->restrictOnDelete();
            $table->string('code', 50)->unique();
            $table->string('name_ar', 200);
            $table->string('name_fr', 200);
            $table->string('address', 255)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email', 150)->nullable();
            $table->unsignedInteger('total_capacity')->default(0);
            $table->boolean('active')->default(true)->index();
            $table->timestamps();

            $table->index(['wilaya_id', 'active']);
        });

        Schema::create('institution_specialites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')->constrained('institutions')->restrictOnDelete();
            $table->foreignId('specialite_id')->constrained('specialites')->restrictOnDelete();
            $table->unsignedInteger('total_capacity')->default(0);
            $table->unsignedInteger('available_seats')->default(0)->comment('Must never be negative');
            $table->boolean('active')->default(true)->index();
            $table->timestamps();

            $table->unique(['institution_id', 'specialite_id'], 'uq_inst_spec');
            $table->index(['specialite_id', 'available_seats', 'active'], 'idx_spec_seats');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('institution_specialites');
        Schema::dropIfExists('institutions');
        Schema::dropIfExists('specialites');
        Schema::dropIfExists('wilayas');
    }
};
