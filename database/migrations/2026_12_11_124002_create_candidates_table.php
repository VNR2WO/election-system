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
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('election_id')->constrained('elections')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('position_id')->constrained('positions')->restrictOnDelete();
            $table->foreignId('political_party_id')->nullable()->constrained('political_parties')->nullOnDelete();
            $table->foreignId('region_id')->constrained('regions')->restrictOnDelete();
            $table->foreignId('province_id')->nullable()->constrained('provinces')->restrictOnDelete();
            $table->foreignId('city_municipality_id')->nullable()->constrained('city_municipalities')->restrictOnDelete();
            $table->foreignId('barangay_id')->nullable()->constrained('barangays')->restrictOnDelete();
            $table->string('first_name', 100);
            $table->string('middle_name', 100)->nullable();
            $table->string('last_name', 100);
            $table->string('suffix', 20)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('occupation', 150)->nullable();
            $table->string('contact_number', 30)->nullable();
            $table->string('contact_email', 150)->nullable();
            $table->text('residential_address')->nullable();
            $table->string('photo')->nullable();
            $table->text('biography')->nullable();
            $table->string('status', 30)->default('active');
            $table->softDeletes();
            $table->timestamps();

            $table->index(['user_id', 'deleted_at']);
            $table->index(['election_id', 'position_id', 'deleted_at']);
            $table->index(['region_id', 'province_id', 'city_municipality_id']);
            $table->index(['last_name', 'first_name']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
