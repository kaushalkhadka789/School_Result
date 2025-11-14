<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->string('specialization')->after('qualification')->nullable();
            $table->string('phone')->after('joining_date')->nullable();
            $table->text('address')->after('phone')->nullable();
            $table->string('status')->default('active')->after('address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->dropColumn(['specialization', 'phone', 'address', 'status']);
        });
    }
};
