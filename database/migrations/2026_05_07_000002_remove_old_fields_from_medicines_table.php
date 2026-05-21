<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medicines', function (Blueprint $table) {
            // Drop the expiry_date column if it exists
            $table->dropColumn('expiry_date');
            // Drop quantity and quantity_ordered as they're now per-stock
            $table->dropColumn('quantity');
            $table->dropColumn('quantity_ordered');
            $table->dropColumn('status');
        });
    }

    public function down(): void
    {
        Schema::table('medicines', function (Blueprint $table) {
            $table->date('expiry_date')->nullable();
            $table->integer('quantity')->default(0);
            $table->integer('quantity_ordered')->default(0);
            $table->string('status')->default('available');
        });
    }
};
