
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();

            $table->foreignId('community_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('category_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('created_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');

            $table->enum('type', ['in_person', 'online'])
                ->default('in_person');

            $table->enum('visibility', ['public', 'members_only'])
                ->default('public');

            $table->enum('status', [
                'draft',
                'published',
                'full',
                'cancelled',
                'ended'
            ])->default('draft');

            $table->unsignedInteger('capacity');

            $table->string('location')->nullable();
            $table->string('meeting_url')->nullable();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->string('cover_image')->nullable();

            $table->timestamps();

            $table->index(['status', 'starts_at']);
            $table->index(['community_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
