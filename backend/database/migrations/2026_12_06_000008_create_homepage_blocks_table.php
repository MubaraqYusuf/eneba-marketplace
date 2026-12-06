<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('homepage_blocks', function (Blueprint $table) {
            $table->id();
            $table->string('block_key')->unique();
            $table->string('title');
            $table->json('config')->nullable();
            $table->unsignedInteger('position')->default(0)->index();
            $table->boolean('is_enabled')->default(true)->index();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('homepage_blocks'); }
};
