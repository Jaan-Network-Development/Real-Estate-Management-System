<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('employee_code', 50)->nullable();
            $table->string('designation', 100)->nullable();
            $table->string('photo_path')->nullable();
            $table->unique(['agency_id', 'employee_code']);
        });

        Schema::table('properties', function (Blueprint $table) {
            $table->string('type', 20)->change();
            $table->string('listing_type', 10)->default('sale');
            $table->string('owner_name')->nullable();
            $table->string('owner_phone', 50)->nullable();
            $table->string('owner_address', 500)->nullable();
            $table->string('map_url', 500)->nullable();
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->json('requirements')->nullable();
        });

        Schema::create('leaves', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 10);
            $table->date('starts_on');
            $table->date('ends_on');
            $table->timestamps();
        });

        Schema::create('call_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->string('outcome', 20);
            $table->dateTime('called_at');
            $table->timestamps();
        });

        Schema::create('report_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('month', 7);
            $table->text('comment');
            $table->timestamps();
            $table->unique(['user_id', 'month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_comments');
        Schema::dropIfExists('call_logs');
        Schema::dropIfExists('leaves');

        Schema::table('customers', fn (Blueprint $table) => $table->dropColumn('requirements'));
        Schema::table('properties', fn (Blueprint $table) => $table->dropColumn(['listing_type', 'owner_name', 'owner_phone', 'owner_address', 'map_url']));

        Schema::table('users', function (Blueprint $table) {
            // MySQL needs another index for the agency foreign key before the unique one can go.
            $table->index('agency_id');
            $table->dropUnique(['agency_id', 'employee_code']);
            $table->dropColumn(['employee_code', 'designation', 'photo_path']);
        });
    }
};
