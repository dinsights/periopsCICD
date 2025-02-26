<?php

namespace RCare\Org\OrgPackages\DomainFeatures\src\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use RCare\Org\OrgPackages\DomainFeatures\src\Http\Requests\DomainFeaturesAddRequest;
use RCare\Org\OrgPackages\DomainFeatures\src\Models\DomainFeatures;
use DataTables;
use Session;
use File;
use DB;

class DomainFeaturesController extends Controller
{
    public function index()
    {
        return view('DomainFeatures::domain-feature-list');
    }

    public function domainLogoImage(Request $request)
    {
        if ($request->hasFile('file')) {
            $image = $request->file('file');
            $url = sanitizeVariable($request->input('url'));
            $time = time();
            $fileExtension = $image->getClientOriginalExtension();
            $newName = "{$url}_{$time}.{$fileExtension}";
            $image->move(public_path('images/usersRcare'), $newName);
            return $newName;
        }
        return null;
    }

    public function fetchDomainFeatures(Request $request)
    {
        if ($request->ajax()) {
            $data = DomainFeatures::with('users')->orderBy('status', 'desc')->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" data-id="' . $row->id . '" class="editDomainFeatures" title="Edit"><i class="editform i-Pen-4"></i></a>';
                    $btn .= $row->status
                        ? '<a href="javascript:void(0)" data-id="' . $row->id . '" class="change_Domainstatus_active"><i class="i-Yess i-Yes" title="Active"></i></a>'
                        : '<a href="javascript:void(0)" data-id="' . $row->id . '" class="change_Domainstatus_deactive"><i class="i-Closee i-Close" title="Inactive"></i></a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('DomainFeatures::domain-feature-list');
    }

    public function createDomainFeatures(DomainFeaturesAddRequest $request)
    {
        $id = sanitizeVariable($request->id);
        $userId = session()->get('userid');
        $data = [
            'url'               => sanitizeVariable($request->url),
            'features'          => sanitizeVariable($request->features),
            'password_attempts' => sanitizeVariable($request->password_attempts),
            'digit_in_otp'      => sanitizeVariable($request->digit_in_otp),
            'otp_max_attempts'  => sanitizeVariable($request->otp_max_attempts),
            'otp_text'          => sanitizeVariable($request->otp_text),
            'otp_email'         => sanitizeVariable($request->otp_email),
            'no_of_days'        => sanitizeVariable($request->no_of_days),
            'status'            => 1,
            'session_timeout'   => sanitizeVariable($request->session_timeout),
            'logoutpoptime'     => sanitizeVariable($request->logoutpoptime),
            'idle_time_redirect'=> sanitizeVariable($request->idle_time_redirect),
            'block_time'        => sanitizeVariable($request->block_time),
            'instance'          => sanitizeVariable($request->instance),
            'updated_by'        => $userId,
        ];
        $domain = DomainFeatures::find($id);
        if ($domain) {
            $newLogo = sanitizeVariable($request->image_path) ?: sanitizeVariable($request->input('hidden_domain_logo'));
            if (!empty($request->image_path)) {
                $oldLogoPath = public_path("images/usersRcare/{$domain->logo}");
                if (File::exists($oldLogoPath)) {
                    File::delete($oldLogoPath);
                }
            }
            $data['logo'] = $newLogo;
            $domain->update($data);
        } else {
            $data['logo'] = sanitizeVariable($request->image_path);
            $data['created_by'] = $userId;
            DomainFeatures::create($data);
        }
    }

    public function editDomainFeatures($id)
    {
        $id = sanitizeVariable($id);
        $domainFeature = DomainFeatures::find($id);
        if (!$domainFeature) {
            return response()->json(['error' => 'Domain feature not found'], 404);
        }
        return [
            'domain_features_form' => $domainFeature->population(),
            'logo_path'            => $domainFeature->logo,
        ];
    }

    public function changeDomainFeaturesStatus(Request $request)
    {
        $id = sanitizeVariable($request->id);
        $domainFeature = DomainFeatures::find($id);
        if (!$domainFeature) {
            return response()->json(['error' => 'Domain feature not found'], 404);
        }
        $domainFeature->update(['status' => !$domainFeature->status]);
        return view('DomainFeatures::domain-feature-list');
    }
}
