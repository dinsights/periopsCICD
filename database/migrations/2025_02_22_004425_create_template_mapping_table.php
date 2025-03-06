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
        Schema::create('ren_core.template_mapping', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('clinic_physician_surgery_id')->nullable()->index();
            $table->unsignedBigInteger('content_template_id')->nullable()->index();
            $table->unsignedBigInteger('decision_tree_template_id')->nullable()->index();
            $table->timestamps();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->foreign('clinic_physician_surgery_id')->references('id')->on('ren_core.clinic_physician_surgery')->onDelete('set null');
            $table->foreign('content_template_id')->references('id')->on('ren_core.content_templates')->onDelete('set null');
            $table->foreign('decision_tree_template_id')->references('id')->on('ren_core.questionnaire_templates')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('ren_core.users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('ren_core.users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ren_core.template_mapping');
    }
};
