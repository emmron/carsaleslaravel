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
        Schema::create('group_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('telegram_group_id')->constrained()->onDelete('cascade');
            $table->string('snapshot_hash')->unique(); // blockchain hash
            $table->integer('member_count');
            $table->json('members_sample')->nullable(); // sample of member info (privacy-safe)
            $table->json('group_data'); // snapshot of group info at time
            $table->string('title'); // title at time of snapshot
            $table->text('description')->nullable();
            $table->timestamp('snapshot_date');
            $table->boolean('is_blockchain_verified')->default(false);
            $table->string('blockchain_tx_hash')->nullable();
            $table->timestamps();

            $table->index('telegram_group_id');
            $table->index('snapshot_hash');
            $table->index('snapshot_date');
            $table->index('is_blockchain_verified');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_snapshots');
    }
};
