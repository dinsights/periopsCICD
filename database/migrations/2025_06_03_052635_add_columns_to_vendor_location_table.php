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
        Schema::table('ren_core.vendors_location', function (Blueprint $table) {
            $table->string('email')->nullable()->after('address'); // or after the relevant column
            $table->string('password')->nullable()->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ren_core.vendors_location', function (Blueprint $table) {
            $table->dropColumn(['email', 'password']);
        });
    }
};
