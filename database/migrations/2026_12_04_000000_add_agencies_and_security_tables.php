<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TENANT_TABLES = [
        'locations', 'categories', 'amenities', 'properties', 'customers', 'bookings',
        'inquiries', 'facebook_posts', 'facebook_accounts', 'role_permissions', 'settings',
    ];

    /**
     * Unique indexes that must become unique per agency.
     */
    private const UNIQUES = [
        'locations' => ['slug'],
        'categories' => ['slug'],
        'amenities' => ['slug'],
        'properties' => ['reference_code'],
        'settings' => ['key'],
        'role_permissions' => ['role', 'permission_key'],
    ];

    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->unsignedInteger('max_users')->nullable();
            $table->unsignedInteger('max_properties')->nullable();
            $table->timestamps();
        });

        foreach ([['Starter', 5, 100], ['Professional', 20, 1000], ['Enterprise', null, null]] as [$name, $users, $properties]) {
            DB::table('plans')->insert([
                'name' => $name, 'max_users' => $users, 'max_properties' => $properties,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        Schema::create('agencies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('plan_id')->nullable()->constrained()->restrictOnDelete();
            $table->enum('status', ['active', 'suspended'])->default('active');
            $table->dateTime('subscription_ends_at')->nullable();
            $table->timestamps();
        });

        // Rows created before multi-tenancy belong to one initial agency.
        $hasData = collect(['users', ...self::TENANT_TABLES])->contains(fn (string $table) => DB::table($table)->exists());

        $agencyId = $hasData ? DB::table('agencies')->insertGetId([
            'name' => DB::table('settings')->where('key', 'site_name')->value('value') ?? 'Default Agency',
            'plan_id' => DB::table('plans')->where('name', 'Enterprise')->value('id'),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]) : null;

        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('agent')->change();
            $table->foreignId('agency_id')->nullable()->after('id')->constrained()->restrictOnDelete();
            $table->text('mfa_secret')->nullable();
            $table->text('mfa_recovery_codes')->nullable();
            $table->timestamp('mfa_confirmed_at')->nullable();
            $table->unsignedBigInteger('mfa_last_used_step')->nullable();
        });

        if ($agencyId !== null) {
            DB::table('users')->update(['agency_id' => $agencyId]);
        }

        foreach (self::TENANT_TABLES as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->unsignedBigInteger('agency_id')->nullable()->after('id');
            });

            if ($agencyId !== null) {
                DB::table($name)->update(['agency_id' => $agencyId]);
            }

            Schema::table($name, function (Blueprint $table) {
                $table->unsignedBigInteger('agency_id')->nullable(false)->change();
            });

            Schema::table($name, function (Blueprint $table) use ($name) {
                $table->foreign('agency_id')->references('id')->on('agencies')->cascadeOnDelete();

                if (isset(self::UNIQUES[$name])) {
                    $table->dropUnique(self::UNIQUES[$name]);
                    $table->unique(['agency_id', ...self::UNIQUES[$name]]);
                }
            });
        }

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            // No foreign keys: entries must outlive the records they describe.
            $table->unsignedBigInteger('agency_id')->nullable()->index();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('event', 64)->index();
            $table->string('subject_type', 64)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->json('context')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamp('created_at')->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');

        foreach (self::TENANT_TABLES as $name) {
            Schema::table($name, function (Blueprint $table) use ($name) {
                $table->dropForeign(['agency_id']);

                if (isset(self::UNIQUES[$name])) {
                    $table->dropUnique(['agency_id', ...self::UNIQUES[$name]]);
                    $table->unique(self::UNIQUES[$name]);
                }

                $table->dropColumn('agency_id');
            });
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agency_id');
            $table->dropColumn(['mfa_secret', 'mfa_recovery_codes', 'mfa_confirmed_at', 'mfa_last_used_step']);
        });

        Schema::dropIfExists('agencies');
        Schema::dropIfExists('plans');
    }
};
