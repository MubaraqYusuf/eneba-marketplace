<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('digital_keys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offer_id')->constrained()->cascadeOnDelete();
            $table->string('key_value')->unique();
            $table->string('status')->default('available')->index();
            // No foreign key here on purpose. order_items points back at
            // digital_keys, so a foreign key both ways would be circular.
            $table->unsignedBigInteger('order_item_id')->nullable()->index();
            $table->timestamp('sold_at')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('digital_keys'); }
};
