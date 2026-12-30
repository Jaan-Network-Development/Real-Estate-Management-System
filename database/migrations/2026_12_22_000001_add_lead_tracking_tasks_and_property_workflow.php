<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->string('source', 20)->default('other');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->date('follow_up_on')->nullable();
            $table->index(['agency_id', 'follow_up_on']);
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->string('source', 20)->nullable();
            $table->string('preferred_contact', 20)->nullable();
            $table->string('lead_status', 20)->default('new');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->date('follow_up_on')->nullable();
            $table->index(['agency_id', 'follow_up_on']);
        });

        // The status column was an enum; the wider workflow needs plain strings.
        Schema::table('properties', function (Blueprint $table) {
            $table->string('status', 20)->default('draft')->change();
            $table->decimal('rental_price', 14, 2)->nullable();
            $table->boolean('negotiable')->default(false);
            $table->string('address', 500)->nullable();
        });

        Schema::create('property_status_changes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('from_status', 20)->nullable();
            $table->string('to_status', 20);
            $table->timestamp('created_at')->nullable();
            $table->index(['property_id', 'created_at']);
        });

        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->text('notes')->nullable();
            $table->date('due_on');
            $table->string('subject_type', 20)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['agency_id', 'completed_at', 'due_on']);
        });

        Schema::create('customer_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('kind', 20)->default('note');
            $table->text('body');
            $table->timestamps();
            $table->index(['customer_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_notes');
        Schema::dropIfExists('tasks');
        Schema::dropIfExists('property_status_changes');

        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn(['rental_price', 'negotiable', 'address']);
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->dropIndex(['agency_id', 'follow_up_on']);
            $table->dropConstrainedForeignId('assigned_to');
            $table->dropColumn(['source', 'preferred_contact', 'lead_status', 'follow_up_on']);
        });

        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropIndex(['agency_id', 'follow_up_on']);
            $table->dropConstrainedForeignId('assigned_to');
            $table->dropColumn(['source', 'follow_up_on']);
        });
    }
};
