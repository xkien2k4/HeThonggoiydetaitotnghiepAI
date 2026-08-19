<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Update projects table
        Schema::table('projects', function (Blueprint $table) {
            if (!Schema::hasColumn('projects', 'student_id')) {
                $table->foreignId('student_id')->nullable()->after('lecturer_id')->constrained('students')->onDelete('set null');
            }
            if (!Schema::hasColumn('projects', 'assigned_at')) {
                $table->timestamp('assigned_at')->nullable()->after('status');
            }
        });

        // Change status column in projects to string/enum for flexible statuses
        // ['draft', 'active', 'pending', 'assigned', 'completed', 'cancelled']
        try {
            DB::statement("ALTER TABLE projects MODIFY COLUMN status VARCHAR(32) NOT NULL DEFAULT 'active'");
            DB::statement("UPDATE projects SET status = 'active' WHERE status = 'open'");
            DB::statement("UPDATE projects SET status = 'cancelled' WHERE status = 'closed'");
        } catch (\Exception $e) {
            // Ignore if driver differs
        }

        // 2. Update registrations table
        Schema::table('registrations', function (Blueprint $table) {
            if (!Schema::hasColumn('registrations', 'applied_at')) {
                $table->timestamp('applied_at')->nullable()->after('note');
            }
            if (!Schema::hasColumn('registrations', 'approved_at')) {
                $table->timestamp('approved_at')->nullable()->after('reviewed_at');
            }
            if (!Schema::hasColumn('registrations', 'rejected_at')) {
                $table->timestamp('rejected_at')->nullable()->after('approved_at');
            }
        });

        try {
            DB::statement("ALTER TABLE registrations MODIFY COLUMN status VARCHAR(32) NOT NULL DEFAULT 'pending'");
        } catch (\Exception $e) {
            // Ignore if driver differs
        }
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn(['applied_at', 'approved_at', 'rejected_at']);
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->dropForeign(['student_id']);
            $table->dropColumn(['student_id', 'assigned_at']);
        });
    }
};
