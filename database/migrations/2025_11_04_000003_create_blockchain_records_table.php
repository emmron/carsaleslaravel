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
        Schema::create('blockchain_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_snapshot_id')->constrained()->onDelete('cascade');
            $table->string('transaction_hash')->unique();
            $table->string('block_number')->nullable();
            $table->string('blockchain_network')->default('ethereum'); // ethereum, polygon, etc
            $table->text('data_hash'); // SHA-256 hash of snapshot data
            $table->text('merkle_root')->nullable(); // for verification
            $table->enum('status', ['pending', 'confirmed', 'failed'])->default('pending');
            $table->integer('confirmations')->default(0);
            $table->timestamp('verified_at')->nullable();
            $table->json('metadata')->nullable(); // gas fees, etc
            $table->timestamps();

            $table->index('transaction_hash');
            $table->index('group_snapshot_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blockchain_records');
    }
};
