<?php

namespace RCare\System\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use RCare\Org\OrgPackages\Users\src\Models\Users;
use Carbon\Carbon;

class UpdatePasswordController extends Controller
{
    /**
     * Handle password update request from token-based reset
     */
    public function update(Request $request)
    {
        // Validate form inputs
        $request->validate([
            'token'    => 'required|string',
            'email'    => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Find user by email and token
        $user = Users::where('email', $request->email)
                     ->where('token', $request->token)
                     ->first();

        if (!$user) {
            return response()->json([
                'success' => 'n',
                'error'   => 'Invalid or expired password reset link',
                'url'     => ''
            ]);
        }

        // Check if token has expired
        if ($user->token_expires_at && Carbon::parse($user->token_expires_at)->isPast()) {
            return response()->json([
                'success' => 'n',
                'error'   => 'Password reset link has expired',
                'url'     => ''
            ]);
        }

        // Update password
        $user->password = Hash::make($request->password);
        $user->token = null;
        $user->token_expires_at = null;
        $user->save();

        return response()->json([
            'success' => 'y',
            'error'   => 'Password updated successfully',
            'url'     => 'login' // Redirect to login after success
        ]);
    }
}
