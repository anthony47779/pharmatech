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
        Schema::create('pharmacies', function (Blueprint $table) {

    // Primary Key
    $table->id();

    /*
    |--------------------------------------------------------------------------
    | User Relationship
    |--------------------------------------------------------------------------
    | Every pharmacy has a user account used for logging in.
    */
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();

    /*
    |--------------------------------------------------------------------------
    | Pharmacy Information
    |--------------------------------------------------------------------------
    */
    $table->string('pharmacy_name');
    $table->string('phone');
    $table->text('address');
    $table->text('city');
    $table->text('district');

    /*
    |--------------------------------------------------------------------------
    | Legal Information
    |--------------------------------------------------------------------------
    */
    $table->string('license_number')->unique();

    /*
    |--------------------------------------------------------------------------
    | Status
    |--------------------------------------------------------------------------
    */
    $table->enum('status', ['active', 'inactive'])->default('active');

    /*
    |--------------------------------------------------------------------------
    | Laravel Timestamps
    |--------------------------------------------------------------------------
    */
    $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pharmacies');
    }
};
