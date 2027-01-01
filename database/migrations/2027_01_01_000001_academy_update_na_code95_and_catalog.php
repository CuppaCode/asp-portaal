<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // "n.v.t." per field (or document) of the driver card, with who and when.
        Schema::create('academy_driver_na', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained('drivers')->cascadeOnDelete();
            $table->string('field', 80);
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();

            $table->unique(['driver_id', 'field']);
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });

        Schema::create('academy_training_catalog', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('cbr_code', 50)->nullable();
            $table->boolean('is_code95')->default(false);
            $table->unsignedTinyInteger('hours')->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamp('hidden_at')->nullable();
            $table->timestamps();
        });

        Schema::table('academy_checklist_items', function (Blueprint $table) {
            $table->unsignedBigInteger('not_applicable_by_user_id')->nullable()->after('not_applicable_reason');
            $table->timestamp('not_applicable_at')->nullable()->after('not_applicable_by_user_id');
            $table->foreign('not_applicable_by_user_id', 'academy_items_na_by_foreign')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('code95_courses', function (Blueprint $table) {
            $table->boolean('is_code95')->default(true)->after('type');
        });
        DB::statement('ALTER TABLE code95_courses MODIFY hours INT UNSIGNED NULL');

        Schema::table('academy_trainings', function (Blueprint $table) {
            $table->boolean('is_code95')->default(false)->after('provider_email');
        });
        DB::table('academy_trainings')->whereNotNull('code95_hours')->update(['is_code95' => true]);
    }

    public function down(): void
    {
        Schema::table('academy_trainings', function (Blueprint $table) {
            $table->dropColumn('is_code95');
        });

        // Trainings without Code 95 did not exist before this update.
        DB::table('academy_training_participants')
            ->whereIn('code95_course_id', DB::table('code95_courses')->where('is_code95', false)->select('id'))
            ->update(['code95_course_id' => null]);
        DB::table('code95_courses')->where('is_code95', false)->delete();
        DB::statement('ALTER TABLE code95_courses MODIFY hours INT UNSIGNED NOT NULL');
        Schema::table('code95_courses', function (Blueprint $table) {
            $table->dropColumn('is_code95');
        });

        Schema::table('academy_checklist_items', function (Blueprint $table) {
            $table->dropForeign('academy_items_na_by_foreign');
            $table->dropColumn(['not_applicable_by_user_id', 'not_applicable_at']);
        });

        Schema::dropIfExists('academy_training_catalog');
        Schema::dropIfExists('academy_driver_na');
    }
};
