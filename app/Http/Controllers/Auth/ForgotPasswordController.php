<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use App\Models\User;

class ForgotPasswordController extends Controller
{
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

    public function sendResetLinkEmail(Request $request)
    {

        // Validate the email
        $request->validate([
            'email' => 'required|email',
        ]);

        // Check if the email exists in the database
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'The provided email address is not registered.']);
        }

        // Generate a new password
        $newPassword = Str::random(10); // Generate a random password of length 10, you can customize this as needed

        // Update the user's password in the users table
        $user = User::where('email', $request->email)->first();
        if ($user) {
            $user->password = bcrypt($newPassword);
            $user->save();
        }

        // Display the new password and redirect link upon success
        return redirect()->route('login')->with('status', 'Your password has been reset. Your new password is: ' . $newPassword);

    }
}
