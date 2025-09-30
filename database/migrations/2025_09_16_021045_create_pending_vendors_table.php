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
        Schema::create('ren_core.pending_vendors', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('physician_id');

            // Vendor Information
            $table->string('vendor_name');
            $table->unsignedBigInteger('vendor_type_id');
            $table->string('fax_number')->nullable();
            $table->string('npi_number')->nullable();
            $table->string('tax_id')->nullable();
            $table->boolean('hipaa_compliant')->default(false);

            // Address
            $table->string('address1')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('zip_code')->nullable();

            // Contact Person Info
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('country_code', 5)->nullable();
            $table->string('phone_number', 20)->nullable();
            $table->string('email')->nullable();

            // Approval workflow
            $table->enum('status', ['pending', 'changes_requested', 'approved', 'rejected'])->default('pending');
            $table->text('admin_notes')->nullable();

            // Audit Fields
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ren_core.pending_vendors');
    }
};
