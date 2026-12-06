<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Search aliases: the short names and abbreviations people actually
     * type, like gta for Grand Theft Auto V or rdr2 for Red Dead
     * Redemption 2. Stored as one comma separated string per product,
     * matched by SearchService next to the title. Simple on purpose,
     * a separate aliases table would be more tables for the same job
     * at this catalogue size.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->text('aliases')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('aliases');
        });
    }
};
