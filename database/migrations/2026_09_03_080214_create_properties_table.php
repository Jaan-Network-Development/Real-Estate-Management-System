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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code')->unique();
            $table->string('title');
            $table->enum('type', ['house', 'land', 'apartment', 'commercial']);
            $table->foreignId('location_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('size_value', 10, 2);
            $table->enum('size_unit', ['perches', 'sqft']);
            $table->decimal('price', 14, 2);
            $table->enum('status', ['available', 'reserved', 'sold', 'draft'])->default('draft');
            $table->unsignedSmallInteger('bedrooms')->nullable();
            $table->unsignedSmallInteger('bathrooms')->nullable();
            $table->foreignId('agent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('listed_date');
            $table->date('sold_at')->nullable();
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
