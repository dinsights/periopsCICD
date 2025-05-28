<?php

namespace RCare\Org\OrgPackages\Vendors\src\Http\Controllers;

use App\Http\Controllers\Controller;
use RCare\Org\OrgPackages\Providers\src\Http\Requests\providersAddRequest;
use RCare\Org\OrgPackages\Providers\src\Http\Requests\ProviderUpdateRequest;
use RCare\Org\OrgPackages\Providers\src\Http\Requests\ProviderPasswordUpdateRequest;
use RCare\Org\OrgPackages\Providers\src\Http\Requests\providersTypeAddRequest;
use RCare\Org\OrgPackages\Providers\src\Http\Requests\providersSubtypeAddRequest;
use RCare\Org\OrgPackages\Providers\src\Http\Requests\SpecialityAddRequest;
use Illuminate\Http\Request;

use RCare\Org\OrgPackages\Users\src\Models\Users;
use RCare\Org\OrgPackages\Providers\src\Models\Providers;
use RCare\Org\OrgPackages\Practices\src\Models\Practices;
// use RCare\Org\OrgPackages\Providers\src\Models\ProviderType;
// use RCare\Org\OrgPackages\Providers\src\Models\ProviderSubtype;
use RCare\Org\OrgPackages\Providers\src\Models\Speciality;
use RCare\Org\OrgPackages\Medication\src\Models\Medication;
use RCare\Org\OrgPackages\Medication\src\Models\ClinicPhysicianSurgery;
use RCare\Patients\Models\Patients;
use Illuminate\Support\Facades\DB;
// use RCare\Rpm\Models\Providers;

use DataTables;
use Hash;
use Redirect, Response;
use Session;
use File;

use Illuminate\Validation\Rule;
use Validator;
use Inertia\Inertia;

class VendorsController extends Controller
{

    public function index()
    {
        //  return view('Holiday::holiday');
        return Inertia::render('Org/Provider/Provider');
    }

    // public function getsubProviders(Request $request){
    //     $provider_type_id = sanitizeVariable($request->provider_type_id);
    //     $param = providerSubtype::where('provider_type_id',sanitizeVariable($request->provider_type_id))->get();
    //     return $param;
    // }

    // public function vendorMain()
    // {
    //     $Medications = Medication::activeMedication();
    //     return view('Vendors::vender-main', compact('Medications'));
    // }
    
    public function vendorMain()
    {
        return view('Vendors::vendor-main');
    }

    public function createprovider(providersAddRequest $request)
    {
        // Prepare user data for the 'users' table
        $userdata = array(
            'f_name'       => sanitizeVariable($request->f_name),
            'l_name'       => sanitizeVariable($request->l_name),
            'm_name'       => sanitizeVariable($request->m_name),
            'role'         => '2',
            'email'        => sanitizeVariable($request->email),
            'password'     => Hash::make(sanitizeVariable($request->input('password'))),
            'created_by'   => session()->get('userid'),
            'updated_by'   => session()->get('userid'),
            'status'       => 1,
            'number'       => str_replace(" ", "", sanitizeVariable($request->phone)),
            'country_code' => sanitizeVariable($request->country_code),
            'address'      => sanitizeVariable($request->address),
            'city'         => sanitizeVariable($request->city),
            'dob'          => sanitizeVariable($request->dob),
            'gender'       => sanitizeVariable($request->gender),
        );

        // Create the user record in 'users' table
        $user = Users::create($userdata);

        // Get the user ID of the newly created user
        $userId = $user->id;

        // If the user ID is valid, create the provider record in 'providers' table
        if ($userId) {
            $provider = Providers::create([
                'physician_id'    => $userId,
                'practice_id'     => sanitizeVariable($request->practice_id),
                'qualification'   => sanitizeVariable($request->qualification),
                'licenese_number' => sanitizeVariable($request->licenese_number),
                'speciality_id'   => sanitizeVariable($request->speciality_id),
                'created_by'      => session()->get('userid'),
                'updated_by'      => session()->get('userid'),
                // 'is_active'       => 1,
            ]);
            $provider_id = $provider->id;
            foreach (sanitizeVariable($request->surgery_id) as $surgeryId) {
                $data = array(
                    'clinic_id'     => sanitizeVariable($request->practice_id),
                    'physician_id'  => $provider_id, //$user->id,
                    'surgery_id'    => $surgeryId,
                    'created_by'    => session()->get('userid'),
                    'updated_by'    => session()->get('userid'),
                    'status'        => 1
                );
                // dd($data);
                ClinicPhysicianSurgery::create($data);
            }
        }
    }

    public function createproviderspeciality(SpecialityAddRequest $request)
    {
        $data = [
            'speciality' => sanitizeVariable($request->speciality),
            'created_by' => session()->get('userid'),
            'updated_by' => session()->get('userid')
        ];
        $user = Speciality::create($data);
    }

    public function updateproviderspeciality(SpecialityAddRequest $request)
    {
        $id = sanitizeVariable($request->id);
        $update = [
            'speciality' => sanitizeVariable($request->speciality),
            'updated_by' => session()->get('userid')
        ];
        $exist = Speciality::where('speciality', sanitizeVariable($request->speciality))->exists();
        if ($exist == true) {
            return "yes";
        } else {
            Speciality::where('id', $id)->update($update);
        }
    }



    ///showing list of roles
    public function providerList(Request $request)
    {
        $configTZ = config('app.timezone');
        $userTZ = Session::get('timezone') ? Session::get('timezone') : config('app.timezone');
        // if ($request->ajax()) {
        $data = DB::select("SELECT
                a.id,
                CONCAT(u.f_name, ' ', u.l_name) AS name,
                u.number,
                u.address,
                u.email,
                -- a.is_active,
                u.status,
                b.name AS practices,
                sp.speciality,
                CONCAT(uc.f_name, ' ', uc.l_name) AS created_by_name,  -- Name of the user who created the record
                to_char(a.updated_at AT TIME ZONE '" . $configTZ . "' AT TIME ZONE '" . $userTZ . "', 'MM-DD-YYYY HH24:MI:SS') AS updated_at
            FROM
                ren_core.providers AS a
            LEFT JOIN
                ren_core.practices AS b ON a.practice_id = b.id
            LEFT JOIN
                ren_core.speciality AS sp ON sp.id = a.speciality_id
            INNER JOIN
                ren_core.users AS u ON a.physician_id = u.id
            LEFT JOIN
                ren_core.users AS uc ON a.created_by = uc.id  -- Join to get the user who created the record
            order by id desc;
            ");
        // dd($data);
        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $btn =    '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="' . $row->id . '" data-original-title="Edit" class="editProvider" title="Edit"><i class=" editform i-Pen-4"></i></a>';
                // if($row->status == 1){
                //     $btn = $btn. '<a href="javascript:void(0)" class="updateProviderStatus" id ="changeProviderstatus_active" data-id="'.$row->id.'"><i class="i-Yess i-Yes" title="Active"></i></a>';
                // }
                // else
                // {
                //     $btn = $btn.'<a href="javascript:void(0)" class="updateProviderStatus" id ="changeProviderstatus_deactive" data-id="'.$row->id.'"><i class="i-Closee i-Close"  title="Inactive"></i></a>';
                // }
                if ($row->status == 1) {
                    $btn = $btn . '<a href="javascript:void(0)" data-id="' . $row->id . '" class="updateProviderStatus" data-toggle="tooltip" data-original-title="Deactive"  title="Deactive"><i class="i-Yess i-Yes"  style="color: green;" ></i></a>';
                } else {
                    $btn = $btn . '<a href="javascript:void(0)" data-id="' . $row->id . '" class="updateProviderStatus" data-toggle="tooltip" data-original-title="Active" title="Active"><i class="i-Closee i-Close"  style="color: red;"></i></a>';
                }
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        // }
        // return view('Providers::provider-list');
    }



    public function SpecialistList(Request $request)
    {
        // if ($request->ajax()) {
        $data = Speciality::with('users')->orderby('id', 'desc')->get();
        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $btn = '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="' . $row->id . '" data-original-title="Edit" class="editSpeciality" title="Edit"><i class=" editform i-Pen-4"></i></a>';
                // if($row->status == 1){
                //     $btn = $btn. '<a href="javascript:void(0)" class="changeSpecialitystatus" id="changeSpecialitystatus_active" data-id="'.$row->id.'"><i class="i-Yess i-Yes" title="Active"></i></a>';
                // }
                // else
                // {
                //     $btn = $btn.'<a href="javascript:void(0)" class="changeSpecialitystatus" id="changeSpecialitystatus_deactive" data-id="'.$row->id.'"><i class="i-Closee i-Close"  title="Inactive"></i></a>';
                // }
                if ($row->status == 1) {
                    $btn = $btn . '<a href="javascript:void(0)" data-id="' . $row->id . '" class="changeSpecialitystatus" data-toggle="tooltip" data-original-title="Deactive"  title="Deactive"><i class="i-Yess i-Yes"  style="color: green;" ></i></a>';
                } else {
                    $btn = $btn . '<a href="javascript:void(0)" data-id="' . $row->id . '" class="changeSpecialitystatus" data-toggle="tooltip" data-original-title="Active" title="Active"><i class="i-Closee i-Close"  style="color: red;"></i></a>';
                }
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        // }
    }


    // provider
    public function updateprovider(ProviderUpdateRequest $request)
    {
        $row_id = sanitizeVariable($request->id);
        $user_id = sanitizeVariable($request->uid);
        $update = array(
            'f_name'       => sanitizeVariable($request->f_name),
            'l_name'       => sanitizeVariable($request->l_name),
            'm_name'       => sanitizeVariable($request->m_name),
            'role'         => '2', //=> sanitizeVariable($request->role),
            'email'        => sanitizeVariable($request->email),
            'updated_by'   => session()->get('userid'),
            // 'status'       => 1,
            'number'       => str_replace(" ", "", sanitizeVariable($request->phone)),
            'country_code' => sanitizeVariable($request->country_code),
            'address'      => sanitizeVariable($request->address),
            'city'         => sanitizeVariable($request->city),
            'dob'          => sanitizeVariable($request->dob),
            'gender'       => sanitizeVariable($request->gender),
        );
        Users::where('id', $user_id)->update($update);
        $providersData = array(
            'physician_id'        => $user_id, //session()->get('userid'),
            'practice_id'         => sanitizeVariable($request->practice_id),
            'qualification'       => sanitizeVariable($request->qualification),
            'licenese_number'     => sanitizeVariable($request->licenese_number),
            'speciality_id'       => sanitizeVariable($request->speciality_id),
            'updated_by'          => session()->get('userid'),
            // 'is_active'           => 1,
        );
        Providers::where('id', $row_id)->where('physician_id', $user_id)->update($providersData);

        $existingSurgeryIds = ClinicPhysicianSurgery::where('physician_id', $row_id)->where('status', 1)->update(['status' => 0]);
        $surgeryIds = sanitizeVariable($request->surgery_id);
        foreach ($surgeryIds as $surgeryId) {
            $data = array(
                'clinic_id'     => sanitizeVariable($request->practice_id),
                'physician_id'  => $row_id,
                'surgery_id'    => $surgeryId,
                'created_by'    => session()->get('userid'),
                'updated_by'    => session()->get('userid'),
                'status'        => 1
            );
            // dd($data);
            ClinicPhysicianSurgery::create($data);
        }
    }


    /*Set an user's password*/
    public function updatePassword(ProviderPasswordUpdateRequest $request)
    {
        $static            = Users::find(sanitizeVariable($request->input("phy_id")));
        $static->password  = Hash::make(sanitizeVariable($request->input("password")));
        $static->save();
        return response()->json($static->json());
    }


    public  function activeSpeciality()
    {
        return Speciality::where("status", 1)->orderBy('speciality', 'asc')->get();
    }

    public function changeProviderstatus($id)
    {
        $id = sanitizeVariable($id);
        $search = Providers::find($id);
        $phy_id  = $search->physician_id;
        $row = Users::find($phy_id);
        //$row->status=!$row->status;
        //$row->save();
        // if($row->save()) {
        //     // return redirect()->route('org_physician');
        // } else {
        //     // return redirect()->route('statuschange');
        // }

        // $id = sanitizeVariable($id);
        // $data = Providers::where('id',$id)->get();
        $status = $row->status;
        // dd($status);
        if ($status == 1) {
            $status = array('status' => 0, 'updated_by' => session()->get('userid'));
            $status1 = array('is_active' => 0, 'updated_by' => session()->get('userid'));
            $update_query = Users::where('id', $phy_id)->orderBy('id', 'desc')->update($status);

            $update_query = Providers::where('id', $id)->orderBy('id', 'desc')->update($status1);
            return "Deactivate";
        } else {
            $status1 = array('is_active' => 1, 'updated_by' => session()->get('userid'));
            $status = array('status' => 1, 'updated_by' => session()->get('userid'));
            $update_query = Providers::where('id', $id)->orderBy('id', 'desc')->update($status1);

            $update_query = Users::where('id', $phy_id)->orderBy('id', 'desc')->update($status);
            return "Activate";
        }
    }

    public function changeProvidertypestatus($id)
    {
        $id = sanitizeVariable($id);
        $row = ProviderType::find($id);
        $row->is_active = !$row->is_active;
        $row->save();
    }

    public function changeProvidersubtypestatus($id)
    {
        $id = sanitizeVariable($id);
        $row = ProviderSubtype::find($id);
        $row->is_active = !$row->is_active;
        $row->save();
    }

    public function changeSpecialitystatus($id)
    {
        // $id = sanitizeVariable($id);
        // $row = Speciality::find($id);
        // $row->status=!$row->status;
        // $row->save();

        $id = sanitizeVariable($id);
        $data = Speciality::where('id', $id)->get();
        $status = $data[0]->status;
        if ($status == 1) {
            $status = array('status' => 0, 'updated_by' => session()->get('userid'));
            $update_query = Speciality::where('id', $id)->orderBy('id', 'desc')->update($status);
            return "Deactivate";
        } else {
            $status = array('status' => 1, 'updated_by' => session()->get('userid'));
            $update_query = Speciality::where('id', $id)->orderBy('id', 'desc')->update($status);
            return "Activate";
        }
    }

    public function providerpopulate($id)
    {
        $id = sanitizeVariable($id);
        // $provider_data = (Providers::self($id) ? Providers::self($id)->population() : "");
        // // dd($provider_data['static']['physician_id']);
        // $result['EditProviderForm'] = $provider_data;
        $provider_data = DB::select("select a.id, u.address, u.email, u.number, a.licenese_number, a.qualification, u.dob,u.gender,u.city,u.country_code,
                a.practice_id, a.speciality_id,u.id as uid, u.f_name, u.l_name, u.m_name
                FROM ren_core.providers as a
                inner join ren_core.users as u on a.physician_id=u.id
                where a.id = $id ");
        $result['EditProviderForm'] = $provider_data;
        $existingSurgeryIds = ClinicPhysicianSurgery::where('physician_id', $provider_data[0]->id)
            ->where('status', 1)
            ->pluck('surgery_id')
            ->toArray();
        $result['existingSurgeryIds'] = $existingSurgeryIds;

        return $result;
    }


    public function specialitypopulate($id)
    {
        $id = sanitizeVariable($id);
        $provider_type_data = (Speciality::self($id) ? Speciality::self($id)->population() : "");
        return $provider_type_data;
    }

    public function getActiveProvidersList(Request $request)
    {
        //  $practiceid=$request->practice_id;
        $providerList = [];
        $providerList = Providers::activeProviders();
        return response()->json($providerList);
    }

    public function getActivePracticeProvidersList(Request $request)
    {
        $practiceid = sanitizeVariable($request->practice_id);
        $providerList = [];
        $providerList = Providers::activePracticeProvider($practiceid);
        return response()->json($providerList);
    }

    public function getProviderByPractice($practiceId)
    {
        // Fetch practices based on practice ID
        if ($practiceId != 'null') {
            $providers = providers::with('users_physician')->where('practice_id', $practiceId)->where('is_active', 1)->get();
            // dd($providers[0]->users_physician['f_name']);
            $options = '<option value="">Select Physician</option>';
            foreach ($providers as $provider) {
                $options .= '<option value="' . $provider->users_physician['id'] . '">' . $provider->users_physician['f_name'] . '' . $provider->users_physician['l_name'] . '</option>';
            }
            return response()->json($options);
        } else {
            $providers = providers::with('users_physician')->where('is_active', 1)->get();
            // Create options for dropdown
            $options = '<option value="">Select Physician</option>';
            foreach ($providers as $provider) {
                $options .= '<option value="' . $provider->id . '">' . $provider->name . '</option>';
            }
            return response()->json($options);
        }
    }

    // public function getProviderByMultiPractices(Request $request) {
    //     $practiceIds = $request->input('practice_ids', []);

    //     if (in_array("0", $practiceIds)) {
    //         $providers = providers::with('users_physician')->get();
    //     } else {
    //         $providers = Providers::with('users_physician')->whereIn('practice_id', $practiceIds)
    //             ->where('is_active', 1)
    //             ->get();
    //     }

    //     return response()->json($providers);
    // }

    public function getProviderByMultiPractices(Request $request)
    {
        $practiceIds = $request->input('practice_ids', []);

        // "0" means "Select All" practices
        if (in_array("0", $practiceIds) || in_array(0, $practiceIds)) {
            $providers = Providers::with('users_physician')
                ->where('is_active', 1)
                ->get();
        } else {
            $providers = Providers::with('users_physician')
                ->whereIn('practice_id', $practiceIds)
                ->where('is_active', 1)
                ->get();
        }
        // dd($providers);

        return response()->json($providers);
    }

    public function getPracticesByProvider($providerId)
    {
        // Fetch practices based on provider ID
        // dd($providerId);
        if ($providerId != 'null') {
            $physician_id = Providers::where('id', $providerId)->value('physician_id');
            $practices = Providers::with('practice')->where('physician_id', $physician_id)->where('is_active', 1)->get();
            //Patients::with('providers','practices')->where('provider_id', $providerId)->get();
            // Create options for dropdown
            // dd($practices);
            $options = '<option value="">Select Practice</option>';
            foreach ($practices as $practice) {
                $options .= '<option value="' . $practice->practice['id'] . '">' . $practice->practice['name'] . '</option>';
            }
            return response()->json($options);
        } else {
            $practices = practices::where('is_active', 1)->get();
            // Create options for dropdown
            $options = '<option value="">Select Practice</option>';
            foreach ($practices as $practice) {
                $options .= '<option value="' . $practice->id . '">' . $practice->name . '</option>';
            }
            return response()->json($options);
        }
    }
    public function getPatientByProviderPractice($providerId, $practiceId)
    {
        // dd($providerId);
        // Fetch patients based on provider ID
        if ($practiceId != 'null' &&  $providerId == 'null') {
            $patients = Patients::with('providers', 'practices') //->where('provider_id', $providerId)
                ->where('practice_id', $practiceId)->where('status', 1)->get();
            // Create options for dropdown

            $options = '<option value="">Select Patient</option>';
            foreach ($patients as $patient) {
                $options .= '<option value="' . $patient->pid . '">' . $patient->fname . ' ' . $patient->lname . '</option>';
            }
        } else if ($providerId != 'null' && $practiceId == 'null') {
            $patients = Patients::with('providers', 'practices') //->where('provider_id', $providerId)
                ->where('provider_id', $providerId)->where('status', 1)->get();
            // Create options for dropdown

            $options = '<option value="">Select Patient</option>';
            foreach ($patients as $patient) {
                $options .= '<option value="' . $patient->pid . '">' . $patient->fname . ' ' . $patient->lname . '</option>';
            }
        } else if ($providerId != 'null' && $practiceId != 'null') {
            $patients = Patients::with('providers', 'practices') //->where('provider_id', $providerId)
                ->where('practice_id', $practiceId)->where('provider_id', $providerId)->where('status', 1)->get();
            // Create options for dropdown

            $options = '<option value="">Select Patient</option>';
            foreach ($patients as $patient) {
                $options .= '<option value="' . $patient->pid . '">' . $patient->fname . ' ' . $patient->lname . '</option>';
            }
        } else {
            $patients = Patients::with('providers', 'practices') // ->where('practice_id',$practiceId)->where('provider_id',$providerId)
                ->get();
            // Create options for dropdown

            $options = '<option value="">Select Patient</option>';
            foreach ($patients as $patient) {
                $options .= '<option value="' . $patient->pid . '">' . $patient->fname . ' ' . $patient->lname . '</option>';
            }
        }
        return response()->json($options);
    }


    public function practicewiseprovider($id)
    {
        $id = sanitizeVariable($id);
        $provider = [];
        //$provider = StageCode::all()->where("stage_id", $id);//->where("status", 1);

        $provider = Providers::where("practice_id", $id)->get(); //->where("status", 1);
        return response()->json($provider);
    }

    public function providerwisesurgery($id)
    {

        $id = sanitizeVariable($id);
        $provider = [];
        //$provider = StageCode::all()->where("stage_id", $id);//->where("status", 1);

        $provider = Providers::where("practice_id", $id)->get(); //->where("status", 1);
        return response()->json($provider);
    }
}
