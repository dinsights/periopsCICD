<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('ren_core.questionnaire_templates', function (Blueprint $table) {
            $table->json('content')->nullable()->after('question');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('ren_core.questionnaire_templates', function (Blueprint $table) {
            $table->dropColumn('content');
        });
    }
};
