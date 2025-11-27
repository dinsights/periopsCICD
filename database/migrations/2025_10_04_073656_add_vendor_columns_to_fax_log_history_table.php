<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ren_core.fax_log_history', function (Blueprint $table) {
            $table->text('vendor_note')->nullable();
            $table->text('note_to_physician')->nullable();
            $table->string('upload_file')->nullable();
            $table->tinyInteger('vendor_note_status')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('ren_core.fax_log_history', function (Blueprint $table) {
            $table->dropColumn([
                'vendor_note',
                'note_to_physician',
                'upload_file',
                'vendor_note_status'
            ]);
        });
    }
};
