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
        Schema::create('ren_core.webhook_event_recevied', function (Blueprint $table) {
             $table->text('hook_id')->primary();           // hook.id (unique per delivery)
            $table->text('event');                         // hook.event
            $table->timestampTz('event_time');             // hook.event_time (UTC)
            $table->text('target')->nullable();
            $table->text('fax_id');                        // data.id (fax session id)
            $table->text('uid')->nullable();
            $table->integer('pages')->nullable();
            $table->text('from_number')->nullable();
            $table->text('to_number')->nullable();
            $table->timestampTz('start_time')->nullable();
            $table->text('file_id')->nullable();
            $table->text('file_name')->nullable();
            $table->text('status')->nullable();
            $table->decimal('cost', 10, 2)->nullable();
            $table->jsonb('raw_payload');  
            $table->timestampTz('received_at')->default(DB::raw('now()'));                 // full body for auditing
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ren_core.webhook_event_recevied');
    }
};
