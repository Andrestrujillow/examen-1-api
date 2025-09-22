<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->string('name', 25);
            $table->text('description')->nullable();
            $table->foreignId('status_id')->constrained('statuses')->onDelete('cascade');
        });
    }
    public function down(): void {
        Schema::dropIfExists('roles');
    }
};
