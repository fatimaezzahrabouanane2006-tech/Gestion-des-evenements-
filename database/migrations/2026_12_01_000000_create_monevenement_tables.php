<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('phone')->nullable();
            $t->string('role', 20)->default('participant')->index();
            $t->string('profile_image')->nullable();
            $t->boolean('is_active')->default(true);
        });
        Schema::create('categories', function (Blueprint $t) {
            $t->id(); $t->string('name')->unique(); $t->text('description')->nullable(); $t->string('image')->nullable(); $t->timestamps();
        });
        Schema::create('venues', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('address'); $t->string('city'); $t->unsignedInteger('capacity');
            $t->text('description')->nullable(); $t->string('image')->nullable(); $t->timestamps();
        });
        Schema::create('events', function (Blueprint $t) {
            $t->id();
            $t->foreignId('organizer_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('venue_id')->constrained()->restrictOnDelete();
            $t->foreignId('category_id')->constrained()->restrictOnDelete();
            $t->string('title'); $t->text('description'); $t->string('image')->nullable();
            $t->date('start_date'); $t->time('start_time'); $t->time('end_time'); $t->date('registration_deadline');
            $t->unsignedInteger('capacity');
            $t->enum('status', ['draft', 'published', 'cancelled'])->default('draft');
            $t->timestamps();
        });
        Schema::create('registrations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('event_id')->constrained()->cascadeOnDelete();
            $t->timestamp('registration_date')->useCurrent();
            $t->enum('status', ['pending', 'validated', 'refused', 'cancelled'])->default('pending');
            $t->string('qr_code_token', 64)->nullable()->unique();
            $t->timestamps();
            $t->unique(['user_id', 'event_id']);
        });
        Schema::create('attendances', function (Blueprint $t) {
            $t->id();
            $t->foreignId('registration_id')->unique()->constrained()->cascadeOnDelete();
            $t->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $t->enum('status', ['present', 'absent']);
            $t->timestamp('check_in_at')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void
    {
        foreach (['attendances', 'registrations', 'events', 'venues', 'categories'] as $n) Schema::dropIfExists($n);
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['phone', 'role', 'profile_image', 'is_active']));
    }
};
