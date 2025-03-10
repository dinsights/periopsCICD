<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('ren_core.domains', function (Blueprint $table) {
            $table->id();
            $table->string('domain_name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('ren_core.users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('ren_core.users')->onDelete('set null');
        });

        Schema::create('ren_core.features', function (Blueprint $table) {
            $table->id();
            $table->string('feature_name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('ren_core.users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('ren_core.users')->onDelete('set null');
        });

        Schema::create('ren_core.domain_feature_config', function (Blueprint $table) {
            $table->id();
            $table->foreignId('domain_id')->constrained('ren_core.domains')->onDelete('cascade');
            $table->foreignId('feature_id')->constrained('ren_core.features')->onDelete('cascade');
            $table->boolean('is_enabled')->default(true);
            $table->string('value')->nullable();
            $table->timestamps();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('ren_core.users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('ren_core.users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('ren_core.domain_feature_config');
        Schema::dropIfExists('ren_core.features');
        Schema::dropIfExists('ren_core.domains');
    }
};
