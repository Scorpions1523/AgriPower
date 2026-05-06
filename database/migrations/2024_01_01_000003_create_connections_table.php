<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('connections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farmer_id')->constrained()->onDelete('cascade');
            $table->foreignId('power_zone_id')->constrained()->onDelete('cascade');
            $table->decimal('allocated_kw', 8, 2);
            $table->enum('status', ['active', 'disconnected', 'pending'])->default('pending');
            $table->date('connected_date');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('connections');
    }
};
