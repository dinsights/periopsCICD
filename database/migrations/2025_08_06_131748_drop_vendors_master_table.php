<?php 
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Use raw SQL to support schema-qualified table
        DB::statement('DROP TABLE IF EXISTS ren_core.vendors_master CASCADE');
    }

    public function down(): void
    {
        // Optionally recreate it (if rollback is needed)
        Schema::create('vendors_master', function ($table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });
    }
};

