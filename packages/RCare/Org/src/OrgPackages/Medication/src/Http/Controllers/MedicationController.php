<?php
namespace RCare\Org\OrgPackages\Medication\src\Http\Controllers;
use App\Http\Controllers\Controller;
use RCare\Org\OrgPackages\Medication\src\Http\Requests\MedicationRequest;
use RCare\Org\OrgPackages\Medication\src\Http\Requests\CategoryRequest;
use RCare\Org\OrgPackages\Medication\src\Http\Requests\SubCategoryRequest;
use Illuminate\Http\Request;
use RCare\Org\OrgPackages\Medication\src\Models\Medication;
use RCare\Org\OrgPackages\Medication\src\Models\ClinicPhysicianSurgery;
use RCare\Org\OrgPackages\Medication\src\Models\Category;
use RCare\Org\OrgPackages\Medication\src\Models\SubCategory;

use RCare\Org\OrgPackages\Vendors\src\Models\VendorTypes;
//use RCare\Org\OrgPackages\Medication\src\Models\Providers;
use DataTables;
use Hash;
use Redirect,Response;
use Session;
use File,DB;
use Illuminate\Validation\Rule;
use Validator;

class MedicationController extends Controller {

    public function index() {
        $vendorTypes = vendorTypes::where('status',1)->get();
        return view('Medication::surgery-main',compact('vendorTypes'));
    }
    
    public function activeCategory(Request $request){
        return Category::where("status", 1)->orderBy('category','asc')->distinct('category')->get();
    }

    public function activeSubCategory(Request $request){
        return SubCategory::where("status", 1)->orderBy('sub_category','asc')->distinct('sub_category')->get();
    }

    

    public function changeSubcategory(Request $request){ 
        // Fetch subcategory based on category
        // dd($request->categoryId);
        if(!empty(sanitizeVariable($request->categoryId))){
            $subcategory = SubCategory::where('category', sanitizeVariable($request->categoryId))->where("status", 1)
            ->get();
            // Create options for dropdown 
            echo '<option value="">Select Sub category</option>';
            foreach ($subcategory as $values) {
                echo '<option value="'.$values->id.'">'.$values->sub_category.'</option>';
            }
        }else{
            echo "<option value=''>Select Sub category</option>";
        }

    }


//     public function addMedication(MedicationRequest $request)
// {
//     $code = sanitizeVariable($request->code);
//     //$name = sanitizeVariable($request->name);
//     $description = sanitizeVariable($request->description);
//     $category = sanitizeVariable($request->category);
//     $sub_category = sanitizeVariable($request->sub_category);
//     $sub_category_id = sanitizeVariable($request->sub_category); // 23
//     $subCategoryModel = SubCategory::find($sub_category_id); // or your model name
//     $name = $subCategoryModel ? $subCategoryModel->sub_category : null; // the actual name
//     $duration = sanitizeVariable($request->duration);
//     $created_by  = session()->get('userid');
//     $status = 1;

//     try {
//         // ✅ Step 1: Handle Category (existing or new)
//         if (is_numeric($category)) {
//             $categoryId = $category;
//         } else {
//             // Check if category already exists (case-insensitive)
//             $existingCategory = Category::whereRaw('LOWER(category) = ?', [strtolower($category)])->first();

//             if ($existingCategory) {
//                 return response()->json([
//                     'status'  => 409,
//                     'field'   => 'category',  // important
//                     'message' => 'Category already exists: ' . $category
//                 ], 409);
//             }

//             // Create new category
//             $newCategory = Category::create([
//                 'category'   => $category,
//                 'status'     => $status,
//                 'created_by' => $created_by,
//                 'updated_by' => $created_by,
//             ]);
//             $categoryId = $newCategory->id;
//         }

//         // ✅ Step 2: Handle SubCategory (existing or new)
//         if (is_numeric($sub_category)) {
//             $subCategoryId = $sub_category;
//         } else {
//             // Check if subcategory already exists for this category
//             $existingSubCategory = SubCategory::where('category', $categoryId)
//                 ->whereRaw('LOWER(sub_category) = ?', [strtolower($sub_category)])
//                 ->first();

//             if ($existingSubCategory) {
//                 return response()->json([
//                     'status'  => 409,
//                     'field'   => 'sub_category',  // important
//                     'message' => 'Sub-category already exists under this category: ' . $sub_category
//                 ], 409);
//             }

//             // Create new subcategory
//             $newSubCategory = SubCategory::create([
//                 'category'     => $categoryId,
//                 'sub_category' => $sub_category,
//                 'status'       => $status,
//                 'created_by'   => $created_by,
//                 'updated_by'   => $created_by,
//             ]);
//             $subCategoryId = $newSubCategory->id;
//         }

//         // ✅ Step 3: Create medication record
//         $medication = Medication::create([
//             'code'         => $code,
//             'name'         => $name,
//             'description'  => $description,
//             'category'     => $categoryId,
//             'sub_category' => $subCategoryId,
//             'duration'     => $duration,
//             'status'       => $status,
//             'created_by'   => $created_by,
//             'updated_by'   => $created_by,
//         ]);

//         return response()->json([
//             'status'  => 200,
//             'message' => 'Medication added successfully',
//             'data'    => $medication
//         ]);

//     } catch (\Exception $e) {
//         return response()->json([
//             'status'  => 500,
//             'message' => 'An error occurred while adding medication',
//             'error'   => $e->getMessage()
//         ], 500);
//     }
// }

public function addMedication(MedicationRequest $request)
{
    $code        = sanitizeVariable($request->code);
    $description = sanitizeVariable($request->description);
    $category    = sanitizeVariable($request->category);
    $sub_category = sanitizeVariable($request->sub_category);
    $duration    = sanitizeVariable($request->duration);
    $created_by  = session()->get('userid');
    $status      = 1;

    try {
        // =========================
        // Step 1: Handle Category (existing or new)
        // =========================
        if (is_numeric($category)) {
            $categoryId = (int)$category;
        } else {
            // Check if category already exists (case-insensitive)
            $existingCategory = Category::whereRaw('LOWER(category) = ?', [strtolower($category)])->first();

            if ($existingCategory) {
                $categoryId = $existingCategory->id; // use existing category
            } else {
                // Create new category
                $newCategory = Category::create([
                    'category'   => $category,
                    'status'     => $status,
                    'created_by' => $created_by,
                    'updated_by' => $created_by,
                ]);
                $categoryId = $newCategory->id;
            }
        }

        // =========================
        // Step 2: Handle SubCategory (existing or new)
        // =========================
        if (is_numeric($sub_category)) {
            // Existing sub-category by ID
            $subCategoryId = (int)$sub_category;
            $subCategoryModel = SubCategory::find($subCategoryId);
            $name = $subCategoryModel ? $subCategoryModel->sub_category : null;
        } else {
            // New sub-category by name
            $existingSubCategory = SubCategory::where('category', $categoryId)
                ->whereRaw('LOWER(sub_category) = ?', [strtolower($sub_category)])
                ->first();

            if ($existingSubCategory) {
                $subCategoryId = $existingSubCategory->id;
                $name = $existingSubCategory->sub_category;
            } else {
                // Create new sub-category
                $newSubCategory = SubCategory::create([
                    'category'     => $categoryId,
                    'sub_category' => $sub_category,
                    'status'       => $status,
                    'created_by'   => $created_by,
                    'updated_by'   => $created_by,
                ]);
                $subCategoryId = $newSubCategory->id;
                $name = $newSubCategory->sub_category;
            }
        }

        // =========================
        // Step 3: Create Medication
        // =========================
        $medication = Medication::create([
            'code'         => $code,
            'name'         => $name,
            'description'  => $description,
            'category'     => $categoryId,
            'sub_category' => $subCategoryId,
            'duration'     => $duration,
            'status'       => $status,
            'created_by'   => $created_by,
            'updated_by'   => $created_by,
        ]);

        return response()->json([
            'status'  => 200,
            'message' => 'Medication added successfully',
            'data'    => $medication
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status'  => 500,
            'message' => 'An error occurred while adding medication',
            'error'   => $e->getMessage()
        ], 500);
    }
}




  


    //showing list of roles 
    // public function MedicationListCopy(Request $request) {
    //     if ($request->ajax()) {
    //     $data = Medication::with('users','category','subcategory')->where('status', 1)->orderBy('id', 'DESC')->get();
    //     return Datatables::of($data)
    //     ->addIndexColumn() 
    //     ->addColumn('action', function($row){
    //     $btn =    '<a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->id.'" data-original-title="Edit" class="editMedication" title="Edit"><i class=" editform i-Pen-4"></i></a>';  
    //     // if($row->status == 1){
    //     //     $btn = $btn. '<a href="javascript:void(0)" data-id="'.$row->id.'/'.$row->status.'" class="change_medicationstatus" id="change_medicationstatus_active"><i class="i-Yess i-Yes" title="Active"></i></a>';
    //     // } else {
    //     //     $btn = $btn. '<a href="javascript:void(0)" data-id="'.$row->id.'/'.$row->status.'" class="change_medicationstatus" id="change_medicationstatus_deactive"><i class="i-Closee i-Close"  title="Inactive"></i></a>';
    //     // }
    //     if($row->status == 1){
    //         $btn = $btn.'<a href="javascript:void(0)" data-id="'.$row->id.'" class="change_medicationstatus" data-toggle="tooltip" data-original-title="Deactive"  title="Deactive"><i class="i-Yess i-Yes"  style="color: green;" ></i></a>';
    //     }else {
    //         $btn = $btn.'<a href="javascript:void(0)" data-id="'.$row->id.'" class="change_medicationstatus" data-toggle="tooltip" data-original-title="Active" title="Active"><i class="i-Closee i-Close"  style="color: red;"></i></a>';
    //     }
    //     return $btn;
    //     })
    //     ->addColumn('addVendor', function ($row) {
    //         $btn = '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$row->id.'/'.$row->name.'" 
    //         data-original-title="Add Vendors" class="addVendorsType" id = "addVendorsType" title="Edit"> <i class="btn btn-success btn-sm add i-Add"></i></a>';  
    //         return $btn;
    //     })
    //     ->rawColumns(['action','addVendor'])
    //     ->make(true);
    //     }
    //     // return view('Medication::surgery-list');
    // }

//     public function MedicationList(Request $request)
// {
//     if ($request->ajax()) {

//         $role   = session()->get('role');
//         $userId = session()->get('userid');


//         if ($role == 1) {
//             // ADMIN → see everything
//             $data = Medication::with('users','category','subcategory')
//                 ->where('status', 1)
//                 ->orderBy('id', 'DESC')
//                 ->get();
//         } else {
//             // $data = Medication::with('users','category','subcategory')
//             //     ->where('status', 1)
//             //     ->where('created_by', $userId)
//             //     ->orderBy('id', 'DESC')
//             //     ->get();
//              $data = Medication::with('users','category','subcategory')
//                 ->where('status', 1)
//                 ->where(function ($q) use ($userId) {
//                     $q->where('created_by', $userId) // own
//                       ->orWhereHas('users', function ($u) {
//                           $u->where('role', 1); // admin-created
//                       });
//                 })
//                 ->orderBy('id', 'DESC')
//                 ->get();
//         }

//         return Datatables::of($data)
//             ->addIndexColumn()
//             ->addColumn('action', function($row) use ($role, $userId) {

//                 // Physician can edit ONLY own data
//                 if ($role == 2 && $row->created_by != $userId) {
//                     return ''; // No buttons
//                 }

//                 $btn = '<a href="javascript:void(0)" data-id="'.$row->id.'" 
//                         class="editMedication" title="Edit">
//                         <i class="editform i-Pen-4"></i></a>';

//                 if ($row->status == 1) {
//                     $btn .= '<a href="javascript:void(0)" data-id="'.$row->id.'" 
//                              class="change_medicationstatus">
//                              <i class="i-Yess i-Yes" style="color:green"></i></a>';
//                 } else {
//                     $btn .= '<a href="javascript:void(0)" data-id="'.$row->id.'" 
//                              class="change_medicationstatus">
//                              <i class="i-Closee i-Close" style="color:red"></i></a>';
//                 }

//                 return $btn;
//             })
//             ->rawColumns(['action'])
//             ->make(true);
//     }
// }

public function MedicationList(Request $request)
{
    if ($request->ajax()) {

        $role   = session()->get('role');
        $userId = session()->get('userid');

        if ($role == 1) {
            // ADMIN → see everything
            $data = Medication::with('users','category','subcategory')
                ->orderBy('id', 'DESC')
                ->get();
        }
        else {
    // PHYSICIAN → see only their own medications
    $data = Medication::with('users','category','subcategory')
        ->where('status', 1)
        ->where('created_by', $userId) // ONLY their own
        ->orderBy('id', 'DESC')
        ->get();
}
        //  else {
        //     // PHYSICIAN → see only their own + admin-created medications
        //     $adminIds = \DB::table('ren_core.users')->where('role', 1)->pluck('id')->toArray();

        //     $data = Medication::with('users','category','subcategory')
        //         ->where('status', 1)
        //         ->where(function ($q) use ($userId, $adminIds) {
        //             $q->where('created_by', $userId)     // Only own
        //               ->orWhereIn('created_by', $adminIds); // Admin-created
        //         })
        //         ->orderBy('id', 'DESC')
        //         ->get();
        // }

        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($row) use ($role, $userId) {

                // Physicians can edit only their own data
                if ($role == 2 && $row->created_by != $userId) {
                    return ''; // No buttons
                }

                $btn = '<a href="javascript:void(0)" data-id="'.$row->id.'" 
                        class="editMedication" title="Edit">
                        <i class="editform i-Pen-4"></i></a>';

                if ($row->status == 1) {
                    $btn .= '<a href="javascript:void(0)" data-id="'.$row->id.'" 
                             class="change_medicationstatus" data-toggle="tooltip" data-original-title="Deactive"  title="Deactive">
                             <i class="i-Yess i-Yes" style="color:green"></i></a>';
                } else {
                    $btn .= '<a href="javascript:void(0)" data-id="'.$row->id.'" 
                             class="change_medicationstatus" data-toggle="tooltip" data-original-title="Active" title="Active">
                             <i class="i-Closee i-Close" style="color:red"></i></a>';
                }

                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}









    public function CategoryList(Request $request){
        if ($request->ajax()) { 
            $data = Category::with('users')->orderBy('id', 'DESC')->get();
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn ='<a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$row->id.'"  data-original-title="Edit" class="editCategory" title="Edit"><i class="editform i-Pen-4"></i></a>';  
                    // if($row->status == 1){
                    //         $btn = $btn. '<a href="javascript:void(0)" class="changeCategorystatus" id="changeCategorystatus_active" data-id="'.$row->id.'/'.$row->status.'" ><i class="i-Yess i-Yes" title="Active"></i></a>';
                    //     }
                    // else
                    // {
                    //     $btn = $btn.'<a href="javascript:void(0)" class="changeCategorystatus" id="changeCategorystatus_deactive" data-id="'.$row->id.'/'.$row->status.'" ><i class="i-Closee i-Close"  title="Inactive"></i></a>';
                    // }
                    if($row->status == 1){
                        $btn = $btn.'<a href="javascript:void(0)" data-id="'.$row->id.'" class="changeCategorystatus" data-toggle="tooltip" data-original-title="Deactive"  title="Deactive"><i class="i-Yess i-Yes"  style="color: green;" ></i></a>';
                    }else {
                        $btn = $btn.'<a href="javascript:void(0)" data-id="'.$row->id.'" class="changeCategorystatus" data-toggle="tooltip" data-original-title="Active" title="Active"><i class="i-Closee i-Close"  style="color: red;"></i></a>';
                    }
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }
        // return view('Medication::category-list');
    }

    
    public function changeCategorystatus($id) {
        // $id = sanitizeVariable($id);
        // $row = Category::find($id);
        // $row->status=!$row->status;
        // $row->save();

        $id = sanitizeVariable($id);  
        $data = Category::where('id',$id)->get(); 
        $status =$data[0]->status;
        if($status==1){
          $status =array('status'=>0, 'updated_by' =>session()->get('userid'));
          $update_query = Category::where('id',$id)->orderBy('id', 'desc')->update($status);
          return "Deactivate";
        }else{
          $status =array('status'=>1, 'updated_by' =>session()->get('userid'));
          $update_query = Category::where('id',$id)->orderBy('id', 'desc')->update($status);
          return "Activate";
        }
    }

    public function populateMedication(Request $request) {   
        $id = sanitizeVariable($request->id);
        $medication = (Medication::self($id) ? Medication::self($id)->population() : "");
        $result['editSurgeryDataForm'] = $medication;    
        return $result;
    }

    // edit users
// public function updateMedication(MedicationRequest $request)
// {
//     $id = sanitizeVariable($request->id);
//     $code = sanitizeVariable($request->code);
//     //$name = sanitizeVariable($request->name);
//     $description = sanitizeVariable($request->description);
//     $category = sanitizeVariable($request->category);
//     $sub_category = sanitizeVariable($request->sub_category);
//     $sub_category_id = sanitizeVariable($request->sub_category); // 23
//     $subCategoryModel = SubCategory::find($sub_category_id); // or your model name
//     $name = $subCategoryModel ? $subCategoryModel->sub_category : null; // the actual name
//     $duration = sanitizeVariable($request->duration);
//     $updated_by = session()->get('userid');
//     $status = 1;

//     try {
//         $medication = Medication::find($id);

//         if (!$medication) {
//             return response()->json([
//                 'status' => 404,
//                 'message' => 'Medication not found'
//             ], 404);
//         }

//         // ✅ Step 1: Handle Category (existing or new)
//         if (is_numeric($category)) {
//             $categoryId = $category;
//         } else {
//             $existingCategory = Category::whereRaw('LOWER(category) = ?', [strtolower($category)])->first();

//             if ($existingCategory) {
//                 // Return 409 if duplicate category exists
//                 return response()->json([
//                     'status'  => 409,
//                     'field'   => 'category',
//                     'message' => 'Category already exists: ' . $category
//                 ], 409);
//             } else {
//                 $newCategory = Category::create([
//                     'category'   => $category,
//                     'status'     => $status,
//                     'created_by' => $updated_by,
//                     'updated_by' => $updated_by,
//                 ]);
//                 $categoryId = $newCategory->id;
//             }
//         }

//         // ✅ Step 2: Handle SubCategory (existing or new)
//         if (is_numeric($sub_category)) {
//             $subCategoryId = $sub_category;
//         } else {
//             $existingSubCategory = SubCategory::where('category', $categoryId)
//                 ->whereRaw('LOWER(sub_category) = ?', [strtolower($sub_category)])
//                 ->first();

//             if ($existingSubCategory) {
//                 // Return 409 if duplicate subcategory exists under this category
//                 return response()->json([
//                     'status'  => 409,
//                     'field'   => 'sub_category',
//                     'message' => 'Sub-category already exists under this category: ' . $sub_category
//                 ], 409);
//             } else {
//                 $newSubCategory = SubCategory::create([
//                     'category'     => $categoryId,
//                     'sub_category' => $sub_category,
//                     'status'       => $status,
//                     'created_by'   => $updated_by,
//                     'updated_by'   => $updated_by,
//                 ]);
//                 $subCategoryId = $newSubCategory->id;
//             }
//         }

//         // ✅ Step 3: Update medication
//         $medication->update([
//             'code'         => $code,
//             'name'         => $name,
//             'description'  => $description,
//             'category'     => $categoryId,
//             'sub_category' => $subCategoryId,
//             'duration'     => $duration,
//             'updated_by'   => $updated_by,
//         ]);

//         return response()->json([
//             'status'  => 200,
//             'message' => 'Medication updated successfully',
//             'data'    => $medication
//         ]);

//     } catch (\Exception $e) {
//         return response()->json([
//             'status'  => 500,
//             'message' => 'An error occurred while updating the medication',
//             'error'   => $e->getMessage()
//         ], 500);
//     }
// }

public function updateMedication(MedicationRequest $request)
{
    $id          = sanitizeVariable($request->id);
    $code        = sanitizeVariable($request->code);
    $description = sanitizeVariable($request->description);
    $category    = sanitizeVariable($request->category);
    $sub_category = sanitizeVariable($request->sub_category);
    $duration    = sanitizeVariable($request->duration);
    $updated_by  = session()->get('userid');
    $status      = 1;

    try {
        $medication = Medication::find($id);

        if (!$medication) {
            return response()->json([
                'status'  => 404,
                'message' => 'Medication not found'
            ], 404);
        }

        // =========================
        // Step 1: Handle Category (existing or new)
        // =========================
        if (is_numeric($category)) {
            $categoryId = (int)$category;
        } else {
            $existingCategory = Category::whereRaw('LOWER(category) = ?', [strtolower($category)])->first();

            if ($existingCategory) {
                $categoryId = $existingCategory->id; // Use existing category
            } else {
                $newCategory = Category::create([
                    'category'   => $category,
                    'status'     => $status,
                    'created_by' => $updated_by,
                    'updated_by' => $updated_by,
                ]);
                $categoryId = $newCategory->id;
            }
        }

        // =========================
        // Step 2: Handle SubCategory (existing or new)
        // =========================
        if (is_numeric($sub_category)) {
            $subCategoryId = (int)$sub_category;
            $subCategoryModel = SubCategory::find($subCategoryId);
            $name = $subCategoryModel ? $subCategoryModel->sub_category : null;
        } else {
            $existingSubCategory = SubCategory::where('category', $categoryId)
                ->whereRaw('LOWER(sub_category) = ?', [strtolower($sub_category)])
                ->first();

            if ($existingSubCategory) {
                $subCategoryId = $existingSubCategory->id;
                $name = $existingSubCategory->sub_category;
            } else {
                $newSubCategory = SubCategory::create([
                    'category'     => $categoryId,
                    'sub_category' => $sub_category,
                    'status'       => $status,
                    'created_by'   => $updated_by,
                    'updated_by'   => $updated_by,
                ]);
                $subCategoryId = $newSubCategory->id;
                $name = $newSubCategory->sub_category;
            }
        }

        // =========================
        // Step 3: Update Medication
        // =========================
        $medication->update([
            'code'         => $code,
            'name'         => $name,
            'description'  => $description,
            'category'     => $categoryId,
            'sub_category' => $subCategoryId,
            'duration'     => $duration,
            'updated_by'   => $updated_by,
        ]);

        return response()->json([
            'status'  => 200,
            'message' => 'Medication updated successfully',
            'data'    => $medication
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status'  => 500,
            'message' => 'An error occurred while updating the medication',
            'error'   => $e->getMessage()
        ], 500);
    }
}




    public function changeMedicationStatus(Request $request) {
        // $id = sanitizeVariable($request->id);
        // $row = Medication::find($id);
        // $row->status=!$row->status;
        // $row->save();


        $id = sanitizeVariable($request->id);  
        $data = Medication::where('id',$id)->get(); 
        $status =$data[0]->status;
        if($status==1){
          $status =array('status'=>0, 'updated_by' =>session()->get('userid'));
          $update_query = Medication::where('id',$id)->orderBy('id', 'desc')->update($status);
          return "Deactivate";
        }else{
          $status =array('status'=>1, 'updated_by' =>session()->get('userid'));
          $update_query = Medication::where('id',$id)->orderBy('id', 'desc')->update($status);
          return "Activate";
        }
    }
 
    // public function getActiveMedicationList() {
    //     $medicationList = [];
    //     $medicationList = Medication::activeMedication();
    //     return response()->json($medicationList);
    // }
    // public function getMedicationName() {
    //     $medicationList = [];
    //     $medicationList = Medication::all();
    //     return $medicationList;
    // }

    public function createCategory(CategoryRequest $request) {
      
        $data = [
        'category'=> sanitizeVariable($request->category),     
        'created_by' =>session()->get('userid'), 
        'updated_by' =>session()->get('userid'),
        'status' => 1,
        ];
        Category::create($data);
       
    }
    
    public function updateCategory(CategoryRequest $request) {
      $id = sanitizeVariable($request->id);
        $data = [
            'category' =>sanitizeVariable($request->category),
            'updated_by' =>session()->get('userid'),
            ];
            
        Category::where('id',$id)->update($data);
    }

     public function populateCategory(Request $request) {   
        $id = sanitizeVariable($request->id);
        $category = (Category::self($id) ? Category::self($id)->population() : "");
        $result['editCategoryForm'] = $category;    
        return $result;
    }
    
    public function changeSubCategorystatus($id) {
        // $id = sanitizeVariable($id);
        // $row = SubCategory::find($id);
        // $row->status=!$row->status;
        // $row->save();

        $id = sanitizeVariable($id);  
        $data = SubCategory::where('id',$id)->get(); 
        $status =$data[0]->status;
        if($status==1){
          $status =array('status'=>0, 'updated_by' =>session()->get('userid'));
          $update_query = SubCategory::where('id',$id)->orderBy('id', 'desc')->update($status);
          return "Deactivate";
        }else{
          $status =array('status'=>1, 'updated_by' =>session()->get('userid'));
          $update_query = SubCategory::where('id',$id)->orderBy('id', 'desc')->update($status);
          return "Activate";
        }
    }

    public function SubCategoryList(Request $request){
        if ($request->ajax()) {
            $data = SubCategory::with('users','category')->orderBy('id', 'DESC')->get();
            // dd($data);
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn ='<a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$row->id.'"  data-original-title="Edit" class="editSubCategory" title="Edit"><i class="editform i-Pen-4"></i></a>';  
                // if($row->status == 1){
                //         $btn = $btn. '<a href="javascript:void(0)" class="changeSubCategorystatus" id="changeSubCategorystatus_active" data-id="'.$row->id.'/'.$row->status.'" ><i class="i-Yess i-Yes" title="Active"></i></a>';
                //     }
                // else
                // {
                //     $btn = $btn.'<a href="javascript:void(0)" class="changeSubCategorystatus" id="changeSubCategorystatus_deactive" data-id="'.$row->id.'/'.$row->status.'" ><i class="i-Closee i-Close"  title="Inactive"></i></a>';
                // }
                if($row->status == 1){
                    $btn = $btn.'<a href="javascript:void(0)" data-id="'.$row->id.'" class="changeSubCategorystatus" data-toggle="tooltip" data-original-title="Deactive"  title="Deactive"><i class="i-Yess i-Yes"  style="color: green;" ></i></a>';
                }else {
                    $btn = $btn.'<a href="javascript:void(0)" data-id="'.$row->id.'" class="changeSubCategorystatus" data-toggle="tooltip" data-original-title="Active" title="Active"><i class="i-Closee i-Close"  style="color: red;"></i></a>';
                }
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }
        // return view('Medication::sub-category-list');
    }

    
     public function populateSubCategory(Request $request) {   
        $id = sanitizeVariable($request->id);
        $org_category = (SubCategory::self($id) ? SubCategory::self($id)->population() : "");
        $result['editSubCategoryForm'] = $org_category;    
        return $result;
    }

    public function updateSubcategory(SubCategoryRequest $request) {
        $id = sanitizeVariable($request->id);
        $data = [ 
            'category' =>sanitizeVariable($request->category),
            'sub_category'=> sanitizeVariable($request->sub_category),
            'updated_by' =>session()->get('userid')
            ];
            
        SubCategory::where('id',$id)->update($data);
    }
    public function createSubCategory(SubCategoryRequest $request) {
        $data = [
        'category' =>sanitizeVariable($request->category),
        'sub_category'=> sanitizeVariable($request->sub_category),
        'created_by' =>session()->get('userid'),
        'updated_by' =>session()->get('userid'),
        'status' => 1,
        ];
        // dd($data);
        $user = SubCategory::create($data);
    }
    
    // public function getSurgeryByMultiProviders(Request $request) {
    //     $providerIds = $request->input('provider_ids', []);
    //     if (in_array("0", $providerIds)) {
    //         // $providers = ClinicPhysicianSurgery::with('physician_surgeries')->get();
    //         $providers =  DB::select("
    //         SELECT DISTINCT s.name, s.id 
    //         FROM ren_core.surgery s
    //         JOIN ren_core.clinic_physician_surgery cps ON s.id = cps.surgery_id
    //     ");
    //     } else {
    //         $providers =  DB::select("
    //             SELECT DISTINCT s.name, s.id 
    //             FROM ren_core.surgery s
    //             JOIN ren_core.clinic_physician_surgery cps ON s.id = cps.surgery_id
    //             WHERE cps.physician_id IN (" . implode(',', $providerIds) . ")
    //         ");
            
    //         // return $medications;
            
            
            
            
    //         // Medication::whereHas('clinicPhysicianSurgeries', function ($query) use ($providerIds) {
    //         //     $query->whereIn('physician_id', $providerIds);
    //         // })->get();
    //     }

    //     return response()->json($providers);
    // }

    // public function getSurgeryByMultiProviders(Request $request)
    // {
    //     // Retrieve provider IDs; ensure they are in the expected format (integer values)
    //     $providerIds = $request->input('provider_ids', []);
        
    //     // If no provider IDs are provided, you can return an empty array or all active surgeries
    //     if(empty($providerIds)) {
    //         return response()->json([]);
    //     }
        
    //     // Build a query to select distinct surgeries by joining the clinic_physician_surgery table.
    //     $query = DB::table('ren_core.surgery as s')
    //         ->distinct()
    //         ->select('s.name', 's.id')
    //         ->join('ren_core.clinic_physician_surgery as cps', 's.id', '=', 'cps.surgery_id');

    //     // Check if "0" (or 0) is in the providerIds to indicate "select all"
    //     if (in_array("0", $providerIds) || in_array(0, $providerIds)) {
    //         // No whereIn clause added – return all surgeries linked via the join.
    //     } else {
    //         $query->whereIn('cps.physician_id', $providerIds);
    //     }
        
    //     $providers = $query->get();

    //     return response()->json($providers);
    // }

    // public function getSurgeryByMultiProviders(Request $request)
    // {
    //     // Retrieve provider IDs from request
    //     $practiceIds = $request->input('practice_ids', []);
    //     // Retrieve provider IDs from request
    //     $providerIds = $request->input('provider_ids', []);

    //     // If no providers are selected, return an empty response
    //     // if (empty($providerIds)) {
    //     //     return response()->json([]);
    //     // }
 
    //     // Query to fetch distinct surgeries
    //     $query = DB::table('ren_core.surgery as s')
    //         ->distinct()
    //         ->select('s.name', 's.id')
    //         ->join('ren_core.clinic_physician_surgery as cps', 's.id', '=', 'cps.surgery_id');

    //     // If "Select All" (0) is NOT selected, filter by physician_id
    //     if (!in_array("0", $providerIds) && !in_array(0, $providerIds)) {
    //         $query->whereIn('cps.physician_id', $providerIds);
    //     }

    //     $surgeries = $query->get();

    //     return response()->json($surgeries);
    // }

    // public function getSurgeryByMultiProviders(Request $request)
    // {
    //     // Retrieve input
    //     $clinicIds = $request->input('practice_ids', []);
    //     $physicianIds = $request->input('provider_ids', []);
    //     // Start base query
    //     $query = DB::table('ren_core.surgery as s')
    //         ->distinct()
    //         ->select('s.name', 's.id')
    //         ->join('ren_core.clinic_physician_surgery as cps', 's.id', '=', 'cps.surgery_id');

    //     // Check if specific providers are selected
    //     if (!empty($providerIds) && !in_array("0", $providerIds) && !in_array(0, $providerIds)) {
    //         $query->whereIn('cps.physician_id', $providerIds);
    //     }
    //     // Else, if only clinics are selected, get providers from them
    //     elseif (!empty($practiceIds) && !in_array("0", $practiceIds) && (empty($providerIds) || in_array("0", $providerIds))) {
    //             $query->whereIn('cps.clinic_id', $practiceIds);
    //             $query->whereIn('cps.physician_id', $providerIds);
    //     }

    //     // Execute and return
    //     $surgeries = $query->get();

    //     return response()->json($surgeries);
    // }
    public function getSurgeryByMultiProviders(Request $request)
    {
        $clinicIds = $request->input('practice_ids', []);
        $physicianIds = $request->input('provider_ids', []);

        $query = DB::table('ren_core.surgery as s')
            ->distinct()
            ->select('s.id', 's.name')
            ->join('ren_core.clinic_physician_surgery as cps', 's.id', '=', 'cps.surgery_id')
            ->where('s.status', 1)               // Only active surgeries
            ->where('cps.status', 1);            // Only active mappings

        $hasClinic = !empty($clinicIds) && !in_array("0", $clinicIds) && !in_array(0, $clinicIds);
        $hasPhysician = !empty($physicianIds) && !in_array("0", $physicianIds) && !in_array(0, $physicianIds);

        if ($hasClinic && $hasPhysician) {
            $query->where(function ($q) use ($clinicIds, $physicianIds) {
                foreach ($clinicIds as $clinicId) {
                    $q->orWhere(function ($subQ) use ($clinicId, $physicianIds) {
                        $subQ->where('cps.clinic_id', $clinicId)
                            ->whereIn('cps.physician_id', $physicianIds);
                    });
                }
            });
        } elseif ($hasPhysician) {
            $query->whereIn('cps.physician_id', $physicianIds);
        } elseif ($hasClinic) {
            $query->whereIn('cps.clinic_id', $clinicIds);
        }

        $surgeries = $query->orderBy('s.name')->get();

        return response()->json($surgeries);
    }    

    public function getClinicPhysicianSurgeryByTemplateId(Request $request)
    {
        $templateId = $request->template_id;

        if (!$templateId) {
            return response()->json(['error' => 'Missing template ID'], 400);
        }

        $tables = [
            'clinic' => [
                'table' => 'ren_core.template_clinics',
                'master' => 'ren_core.practices',
                'foreign_key' => 'clinic_id',
                'name_column' => 'name'
            ],
            'physician' => [
                'table' => 'ren_core.template_physicians',
                'master' => 'ren_core.providers',
                'foreign_key' => 'physician_id',
                'user_table' => 'ren_core.users',
                'provider_foreign_key' => 'physician_id',
                'f_name' => 'f_name',
                'l_name' => 'l_name'
            ],
            'surgeries' => [
                'table' => 'ren_core.template_surgeries',
                'master' => 'ren_core.surgery',
                'foreign_key' => 'surgery_id',
                'name_column' => 'name'
            ],
        ];

        $data = collect($tables)->mapWithKeys(function ($table, $key) use ($templateId) {
            if ($key === 'physician') {
                return [$key => DB::table($table['table'])
                    ->join($table['master'], "{$table['table']}.{$table['foreign_key']}", '=', "{$table['master']}.id")
                    ->join($table['user_table'], "{$table['master']}.{$table['provider_foreign_key']}", '=', "{$table['user_table']}.id")
                    ->where("{$table['table']}.template_id", $templateId)
                    ->where("{$table['table']}.status", 1)
                    ->select(
                        DB::raw("MIN({$table['table']}.id) as template_mapping_id"),
                        DB::raw("{$table['table']}.{$table['foreign_key']} as physician_id"),
                        DB::raw("CONCAT({$table['user_table']}.{$table['f_name']}, ' ', {$table['user_table']}.{$table['l_name']}) as name")
                    )
                    ->groupBy(
                        DB::raw("{$table['table']}.{$table['foreign_key']}"),
                        DB::raw("CONCAT({$table['user_table']}.{$table['f_name']}, ' ', {$table['user_table']}.{$table['l_name']})")
                    )
                    ->get()];
            } else {
                return [$key => DB::table($table['table'])
                    ->join($table['master'], "{$table['table']}.{$table['foreign_key']}", '=', "{$table['master']}.id")
                    ->where("{$table['table']}.template_id", $templateId)
                    ->where("{$table['table']}.status", 1)
                    ->select(
                        DB::raw("MIN({$table['table']}.id) as template_mapping_id"),
                        "{$table['table']}.{$table['foreign_key']} as mapped_id",
                        "{$table['master']}.{$table['name_column']} as name"
                    )
                    ->groupBy(
                        DB::raw("{$table['table']}.{$table['foreign_key']}"),
                        DB::raw("{$table['master']}.{$table['name_column']}")
                    )
                    ->get()];
            }
        });

        return response()->json($data, 200);
    }
        
} 