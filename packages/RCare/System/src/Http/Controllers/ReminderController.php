<?php

namespace App\Http\Controllers;

use RCare\Org\OrgPackages\DomainFeatures\src\Models\DomainFeatures;
use RCare\Messaging\Models\MessageLog;
use RCare\Patients\Models\PatientQuestionnaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReminderController extends Controller
{
    public function getReminderSettings()
    {
        $settings = DomainFeatures::first();
        return response()->json([
            'business_start_time' => $settings->business_start_time,
            'business_end_time' => $settings->business_end_time,
            'reminder_frequency' => $settings->reminder_frequency,
            'template_text' => $settings->template_text
        ]);
    }

    public function updateReminderSettings(Request $request)
    {
        $validated = $request->validate([
            'business_start_time' => 'required|date_format:H:i:s',
            'business_end_time' => 'required|date_format:H:i:s',
            'reminder_frequency' => 'required|integer|min:1',
            'template_text' => 'required|string'
        ]);

        $settings = DomainFeatures::first();
        $settings->update($validated);

        return response()->json(['message' => 'Settings updated successfully']);
    }

    public function getReminderLogs(Request $request)
    {
        $query = MessageLog::with(['patient', 'questionnaire'])
            ->select('message_log.*', 
                DB::raw('(SELECT COUNT(*) FROM message_log ml2 
                         WHERE ml2.patient_id = message_log.patient_id 
                         AND ml2.module_id = message_log.module_id) as total_reminders'))
            ->orderBy('created_at', 'desc');

        // Apply filters
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('date_from')) {
            $query->where('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->where('created_at', '<=', $request->date_to);
        }

        $logs = $query->paginate(20);

        return response()->json($logs);
    }

    public function getReminderStats()
    {
        $stats = [
            'total_sent' => MessageLog::count(),
            'successful' => MessageLog::where('status', 'sent')->count(),
            'failed' => MessageLog::where('status', 'failed')->count(),
            'pending_questionnaires' => PatientQuestionnaire::where('submit_status', 0)
                ->where('created_at', '>=', now()->subHours(24))
                ->count()
        ];

        return response()->json($stats);
    }
} 