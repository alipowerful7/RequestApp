<?php

use App\Enums\CircuitBreaker;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('websites', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('url', 300)->unique();
            $table->enum('circuit_breaker_status', CircuitBreaker::toArray())->default(CircuitBreaker::Close->value);
            $table->unsignedBigInteger('circuit_breaker_open_time')->nullable();
            $table->unsignedInteger('failure_count')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('websites');
    }
};
