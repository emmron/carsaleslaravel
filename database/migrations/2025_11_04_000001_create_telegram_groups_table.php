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
        Schema::create('telegram_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('telegram_group_id')->unique(); // Telegram's group ID
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('username')->nullable(); // @groupusername if public
            $table->string('type')->default('group'); // group, supergroup, channel
            $table->integer('member_count')->default(0);
            $table->string('invite_link')->nullable();
            $table->boolean('is_verified')->default(false); // verified on blockchain
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_snapshot_at')->nullable();
            $table->json('metadata')->nullable(); // additional group info
            $table->timestamps();

            $table->index('user_id');
            $table->index('telegram_group_id');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('telegram_groups');
    }
};
