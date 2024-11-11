<?php 
namespace RCare\Patients\Http\Controllers;
use App\Http\Controllers\Controller;
use RCare\Patients\Models\Patients;
use RCare\Org\OrgPackages\src\Models\Users;
use RCare\Org\OrgPackages\Practices\src\Models\Practices; 
use RCare\Org\OrgPackages\Providers\src\Models\Providers; 
use RCare\Patients\Models\PatientSurgeryHistory;
use RCare\System\Traits\DatesTimezoneConversion; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 
use Illuminate\Support\Facades\Log;
use DataTables;
use Carbon\Carbon;  
use Session; 

class PatientLogController extends Controller
{

    public function PatientLogsReport(Request $request) 
    {
        return view('Patients::patient.patient-log-details');
    }

    public function fetchSurgeryLogs(Request $request) {
        $patient = sanitizeVariable($request->route('patient_id'));
        $surgery_date = sanitizeVariable($request->route('surgery_date'));
        $que_status = sanitizeVariable($request->route('que_status'));
        $logged_in_id = session()->get('userid'); 
        $role = session()->get('role');
        $qry = PatientSurgeryHistory::with('users')->get();
        // $data = DB::select($qry);
        return Datatables::of($qry)
        ->make(true);
       
    }



}



