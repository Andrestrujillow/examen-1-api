<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->string('short_name', 100)->nullable();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->integer('estimated_time')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->integer('visual_order')->nullable();
            $table->text('recommendations')->nullable();
            $table->boolean('require_appointment')->default(false);
            $table->string('color', 20)->nullable();
            $table->foreignId('status_id')->constrained('statuses')->onDelete('cascade');
            $table->foreignId('business_id')->constrained('businesses')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
        });
    }
    public function down(): void {
        Schema::dropIfExists('services');
    }
};
