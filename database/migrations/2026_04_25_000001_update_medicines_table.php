<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medicines', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->cascadeOnDelete();
            $table->integer('quantity')->default(0)->after('expiry_date');
            $table->string('status')->default('available')->after('quantity'); // available, ordered, discontinued
            $table->integer('quantity_ordered')->default(0)->after('quantity'); // Track actual ordered quantity
        });
    }

    public function down(): void
    {
        Schema::table('medicines', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'quantity', 'status', 'quantity_ordered']);
        });
    }
};
