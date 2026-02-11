<?php 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('patients.patient_surgery_reminders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('patient_id');
            $table->unsignedBigInteger('surgery_id');
            $table->time('arrival_time');
            $table->integer('npo_hours');
            $table->unsignedBigInteger('sent_by')->nullable(); // provider/user
            $table->timestamp('sent_at')->useCurrent();
            $table->timestamps();
            // Optional indexes
            $table->index('patient_id');
            $table->index('surgery_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients.patient_surgery_reminders');
    }
};
