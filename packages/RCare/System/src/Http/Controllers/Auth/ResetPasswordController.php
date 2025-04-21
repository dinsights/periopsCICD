<?php

namespace RCare\System\Http\Controllers\Auth;
use RCare\RCareAdmin\AdminPackages\Users\src\Models\User;
use RCare\Org\OrgPackages\Users\src\Models\Users;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;
use RCare\System\src\Http\Requests\PasswordUpdateRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Hash;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rules\Password;
use RCare\Org\OrgPackages\Users\src\Http\Requests\OrgUserPasswordUpdateRequest;


 
class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    use ResetsPasswords;

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
        $this->middleware('guest');
    }

    public function updatePassword(OrgUserPasswordUpdateRequest $request) {   
        $email    = sanitizeVariable($request->input('email'));
        $password = sanitizeVariable($request->input('password'));
        // $login_as = sanitizeVariable($request->input('login_as'));
        $Auth_exist = Users::where('email', $email)->first(); 
        if($Auth_exist){
            $Auth = Users::where('email', $email)->where('status', 1)->first(); 
            if($Auth){
                $update_password = Users::where('email', $email)->update(['password' =>Hash::make($password),'token_expires_at' => Carbon::now()]);
                if($update_password) {
                    $response['success']='y';
                    $response['url']='login';
                    $response['error']='Your password reset successfully.';
                }
                else {
                    $response['success']='n';
                    $response['url']='';
                    $response['error']='Sorry unable to reset password!!!';
                }
            } else {
            $response['success']='n';
            $response['url']='';
            $response['error']='You are temporary blocked, please contact to admin';
            }
        } else {
            $response['success']='n';
            $response['url']='';
            $response['error']='Invalid User!!!';
        }
          
        echo '{ "data":[ '. json_encode( $response) .']}';
    }
  
    public function showResetForm(Request $request) {  
        $redirect = URL::to('/').'/password_requestform'; 
        $token   = sanitizeVariable($request->route('token'));
        $Auth_check = Users::where('token', $token)->first();
        // dd($Auth_check);
        if(!empty($Auth_check)) {
         $chk_attempts = Users::where('token', $token)->first();
           $tokenExpiresAt = $chk_attempts->token_expires_at;
            // Use Carbon to parse the date
            $date = Carbon::parse($tokenExpiresAt);
            if ($date->isPast()) {
                // If the token has expired, show the session expired message
                echo 'Password session has expired. Redirect URL - <a href="'.$redirect.'">Click here to reset your password</a>';

                //return view('Theme::layouts_2.url-session-expired');
            } else {
                // Token is still valid, proceed with your logic
                return view('System::passwords.reset');
            }
        
        }else{ 
            echo 'Password session has expired. Redirect URL - <a href="'.$redirect.'">Click here to reset your password</a>';

            //return view('Theme::layouts_2.url-session-expired');
        }
          
    }

    public function updatePassword_bk(Request $request) {   
        $email    = sanitizeVariable($request->input('email'));
        $password = sanitizeVariable($request->input('password'));
        $login_as = sanitizeVariable($request->input('login_as'));

        if($login_as=='1') {
            $Auth_check = User::where("email", $email)->first();
            if(!empty($Auth_check)) {
                $Auth = User::where("email", $email)->where("status", 1)->first(); 
                if($Auth){
                    $update_password = User::where('email', $email)->update(['password' =>Hash::make($password)]);
                    if($update_password) {
                        $response['success']='y';
                        $response['url']='login';
                        $response['error']='Your Password successfully update';
                    } else {
                        $response['success']='n';
                        $response['url']='';
                        $response['error']='Sorry Your password is not reset!!!';
                    }
                } else {
                    $response['success']='n';
                    $response['url']='';
                    $response['error']='You are temporary blocked, please contact to admin';
                }
            } else {
                if ($email=='') {
                    $response['success']='n';
                    $response['url']='';
                    $response['error']="All feild are Required";
                }else{
                    $response['success']='n';
                    $response['url']='';
                    $response['error']="Email Id doesn't exist";
                }
            }     
        } elseif ($login_as=='2') {
            $Auth_check = Users::where("email", $email)->first();    
            if($Auth_check) {
                $Auth = Users::where("email", $email)->where("status", 1)->first(); 
                if($Auth) {
                    $update_password = Users::where('email', $email)->update(['password' =>Hash::make($password)]);
                    if($update_password) {
                        $response['success']='y';
                        $response['url']='login';
                        $response['error']='Your Password successfully update';
                    } else {
                        $response['success']='n';
                        $response['url']='';
                        $response['error']='Sorry Your password is not reset!!!';
                    }
                } else {
                    $response['success']='n';
                    $response['url']='';
                    $response['error']='You are temporary blocked, please contact to admin';
                }
            } else {
                if ($email=='') {
                    $response['success']='n';
                    $response['url']='';
                    $response['error']="All feild are Required";
                } else {
                    $response['success']='n';
                    $response['url']='';
                    $response['error']="Email Id doesn't exist";
                }
            }     
        }
        echo '{ "data":[ '. json_encode( $response) .']}';
    }
}