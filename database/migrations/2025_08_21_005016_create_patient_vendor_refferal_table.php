<?php 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePatientVendorRefferalTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('patients.patient_vendor_refferal', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('vendor_type_id');
            $table->unsignedBigInteger('vendor_id');
            $table->unsignedBigInteger('patient_id');
            $table->text('comment')->nullable();
            $table->date('schedule_start_date')->nullable();
            $table->time('schedule_time')->nullable();
            $table->tinyInteger('refferal_status')->default(0); // e.g., 0 = pending
            $table->tinyInteger('status')->default(1); // e.g., 1 = active
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            // Optional foreign keys (uncomment if needed)
            // $table->foreign('vendor_id')->references('id')->on('vendors');
            // $table->foreign('patient_id')->references('id')->on('patients');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients.patient_vendor_refferal');
    }
}
