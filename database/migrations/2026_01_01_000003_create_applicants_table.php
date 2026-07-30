<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applicants', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->char('nin_hmac', 64)->unique()->comment('HMAC SHA-256 for duplicate lookup without raw NIN exposure');
            $table->text('nin_encrypted')->comment('AES-256 encrypted raw NIN via Laravel Crypt');
            $table->char('nin_last4', 4)->comment('Last 4 digits for masked UI display');
            $table->string('nom_ar', 100);
            $table->string('prenom_ar', 100);
            $table->string('nom_fr', 100);
            $table->string('prenom_fr', 100);
            $table->date('date_of_birth')->index();
            $table->enum('gender', ['M', 'F']);
            $table->string('phone', 30)->unique();
            $table->string('email', 150)->unique();
            $table->unsignedSmallInteger('encryption_key_version')->default(1);
            $table->timestamps();

            $table->index(['nom_ar', 'prenom_ar']);
            $table->index(['nom_fr', 'prenom_fr']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applicants');
    }
};
