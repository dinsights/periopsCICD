<?php
namespace RCare\System\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Mail;
use Redirect;
use Carbon\Carbon;
use Auth;
use Hash;
use DB;
use Validator;
use Session;
use Twilio\Rest\Client;
use Twilio\Jwt\ClientToken;
use Twilio\Exceptions\TwilioException;
use Twilio\TwiML\MessagingResponse;

use Illuminate\Support\Facades\Password;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use RCare\System\src\Http\Requests\PasswordResetRequest;
use Illuminate\Http\Request;
use RCare\System\Models\PasswordReset;
use RCare\RCareAdmin\AdminPackages\Configuration\src\Models\Configurations;
use RCare\Org\OrgPackages\DomainFeatures\src\Models\DomainFeatures;
use RCare\Org\OrgPackages\Users\src\Models\RenUserLoginHistory; 
use RCare\RCareAdmin\AdminPackages\Users\src\Models\User;
use RCare\Org\OrgPackages\Users\src\Models\Users;
use URL;
use RCare\System\Models\MfaTextingLog;
use App\Mail\MailPHP;


class ForgotPasswordController extends Controller
{
    public const HASH_LENGTH = 64;

    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
        $this->middleware('guest');
    }
 
    public function showLinkRequestForm() {
      return view('System::passwords.email');
    }


    public function sendResetLinkEmail(Request $request){
        $base_url = URL::to('/');
        $email_address = strtolower(sanitizeVariable($request->input('email')));
        $response = array();
        $message =  array();
        $Auth_check = Users::where('email', $email_address)->first();
            if(!empty($Auth_check)){
                $token = createHash(self::HASH_LENGTH);
                $rcare_user = Users::where('email',$email_address)->update(['token' => $token,'token_expires_at' => Carbon::now()->addHours(24)]);  
                $Auth = Users::where('email', $email_address)->where('status', 1)->first(); 
                if($Auth){ 
                //    $resetRequest = PasswordReset::createRequest($Auth);
                     $data = array(
                        'email'=> $Auth->email,  
                        'name'=> $Auth->f_name.' '.$Auth->l_name, 
                        'url'=> $base_url.'/password/reset/'.$Auth->token,
                        'link'=> $base_url.'/login'
                    );
                    $data['message'] = 'Hi '. $data["name"];
                    $mailData = [
                    'title' => 'Periop Ortho Reset Password',
                    'body' => $data['message'],
                    'message' => 'A password reset has been requested for the account associated with this email.
                        Please click on the following link below in order to reset your password. This link will be active for 24 hours:

                        ' . strip_tags($data['url']) . '

                        If this was you, you are all set! 

                        If you did not request a password reset, please contact the Periop Ortho Team immediately by replying to this email. 
                        Please do not attempt to log in or reset your password if this was not requested by you. 
                        Our admin team will be in touch with you via email or phone for any additional steps that need to be taken.',

                    'button_text' => 'Regards Team Periop Ortho',
                    'button_url' => strip_tags($data['link']),
                    'link' => '',
                    
                ];
                 try {
                    // Send the email using the Mailable
                     Mail::to($data['email'])->send(new MailPHP($mailData));
              

                    // Optionally, you can check if there were any failures
                    // Note: In Laravel 10, Mail::failures() is removed, so you rely on exceptions
                    $response = [
                        'success' => 'y',
                        'url' => '',
                        'error' => 'Your request has been accepted. Please check your email.'
                    ];
                } catch (\Exception $e) {
                    // Log the error for debugging
                    \Log::error('Mail Error: ' . $e->getMessage());

                    $response = [
                        'success' => 'n',
                        'url' => 'password_reset',
                        'error' => 'Sorry, we were unable to send an email. Please try again.'
                    ];
                }
            
                } else {
                    $response['success']='n';
                    $response['url']='password_reset';
                    $response['error']='You are temporary blocked, please contact to admin';
                }
            } else {
                $response['success']='n';
                $response['url']='password_reset';
                $response['error']="Email Id doesn't exist";
            }  
        echo '{ "data":[ '. json_encode( $response) .']}';
    }

    
    public function setLogInLog_user_not_exist_ren_Core($email){
        RenUserLoginHistory::create(
        [
        // 'userid' => '',
        'user_email' =>$email,
        'login_time'=>Carbon::now(),
        'ip_address'=>request()->getClientIp(),
        // 'mac_address'=>'',
        'login_attempt_status'=>0,
        ]); 
    }

    public function setTextingLog($id,$type,$sent_type,$content,$sent_to){
        // $created_by = Auth::guard('users')->user()->id;
        MfaTextingLog::create( 
            [
            'user_id' => $id,
            'sent_to' =>$sent_to,
            'type'=>$type,
            'sent_type' =>$sent_type,
            'content' => strip_tags($content),
            'created_by' =>$id,
            'updated_by' =>$id,
            'message_id' =>'',
            'status' =>''
            ]);
    }
}