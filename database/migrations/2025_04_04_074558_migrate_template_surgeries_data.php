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
        // Insert data into template_surgeries
        DB::statement("
            INSERT INTO ren_core.template_surgeries (template_type, template_id, surgery_id, status, created_at, updated_at, created_by, updated_by) 
            SELECT 'DT', id, surgery, 1, now(), now(), created_by, updated_by FROM ren_core.questionnaire_templates where surgery is not null;
        ");

        // Update scheduler table
        DB::statement("UPDATE ren_core.scheduler SET scheduler_type = 0;");
        DB::statement("UPDATE ren_core.scheduler SET template_type = 'DT' WHERE que_temp_id IS NOT NULL;");
        DB::statement("UPDATE ren_core.scheduler SET template_type = 'CT' WHERE que_temp_id IS NULL AND content_temp_id IS NOT NULL;");

        // Update questionnaire_templates content column
        DB::statement("
            UPDATE ren_core.questionnaire_templates qt
            SET content = ct.content->>'message'
            FROM ren_core.scheduler s
            JOIN ren_core.content_templates ct ON s.content_temp_id = ct.id
            WHERE s.que_temp_id IS NOT NULL 
            AND s.content_temp_id IS NOT NULL
            AND s.que_temp_id = qt.id;
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Rollback changes (if necessary)
        DB::statement("DELETE FROM ren_core.template_surgeries WHERE template_type = 'DT';");

        DB::statement("UPDATE ren_core.scheduler SET template_type = NULL WHERE template_type IN ('DT', 'CT');");
        DB::statement("UPDATE ren_core.scheduler SET scheduler_type = NULL WHERE scheduler_type = 0;");

    }
};
