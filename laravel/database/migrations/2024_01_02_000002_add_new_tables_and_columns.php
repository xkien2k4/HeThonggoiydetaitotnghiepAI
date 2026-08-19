<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add is_active to users
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('role');
        });

        // 2. Add rejection_reason to registrations
        Schema::table('registrations', function (Blueprint $table) {
            $table->text('rejection_reason')->nullable()->after('note');
        });

        // 3. Add matching_score and completion_probability to recommendation_histories
        Schema::table('recommendation_histories', function (Blueprint $table) {
            $table->decimal('matching_score', 5, 2)->nullable()->after('input_data');
            $table->decimal('completion_probability', 5, 2)->nullable()->after('matching_score');
        });

        // 4. Create notifications table
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('message');
            $table->string('type')->default('info'); // info, success, warning, danger
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        // 5. Create recommendation_feedbacks table
        Schema::create('recommendation_feedbacks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('recommendation_history_id')->nullable()->constrained('recommendation_histories')->onDelete('set null');
            $table->tinyInteger('rating')->default(5); // 1-5 or 1 for useful, 0 for not useful
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recommendation_feedbacks');
        Schema::dropIfExists('notifications');

        Schema::table('recommendation_histories', function (Blueprint $table) {
            $table->dropColumn(['matching_score', 'completion_probability']);
        });

        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn('rejection_reason');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
};
