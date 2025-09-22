<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('customizations', function (Blueprint $table) {
            $table->id();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->foreignId('business_id')->constrained('businesses')->onDelete('cascade');
            $table->string('name', 200);
            $table->text('slogan')->nullable();
            $table->text('business_description')->nullable();
            $table->string('primary_color', 7)->nullable();
            $table->string('secondary_color', 7)->nullable();
            $table->string('logo', 255)->nullable();
            $table->string('favicon', 255)->nullable();
        });
    }
    public function down(): void {
        Schema::dropIfExists('customizations');
    }
};
