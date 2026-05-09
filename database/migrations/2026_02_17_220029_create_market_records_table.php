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
        Schema::create('market_records', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->index();
            $table->string('type', 40)->nullable()->index();
            $table->string('name')->nullable();
            $table->decimal('buying', 20, 6)->nullable();
            $table->decimal('selling', 20, 6)->nullable();
            $table->decimal('change_rate', 12, 4)->nullable();
            $table->decimal('usd_price', 20, 6)->nullable();
            $table->decimal('try_price', 20, 6)->nullable();
            $table->dateTime('source_update_at')->nullable()->index();
            $table->dateTime('fetched_at')->index();
            $table->json('payload')->nullable();
            $table->timestamps();
            $table->index(['code', 'fetched_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('market_records');
    }
};
