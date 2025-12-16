<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\User;

class MyAccountController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $page = 'My Account';

        if (auth()->check()) {
            $clientinfo = DB::table('clients')->where('user_id', Auth::user()->id)->first();
            $userinfo = DB::table('users')->where('id', Auth::user()->id)->first();
            return view('account', compact('page', 'clientinfo', 'userinfo'));
        } else {
            return view('account', compact('page'));
        }
    }

    public function edit_info(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'firstname' => 'required',
            'lastname' => 'required',
            'messenger' => 'required',
            'address' => 'required',
            'phone' => ['required', 'numeric', 'regex:/^09\d{9}$/'],
        ], [
            'phone.regex' => 'Phone number must start with 09 and be 11 digits long.',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
    
        DB::table('clients')->where('user_id', Auth::user()->id)->update([
            'name' => $request->input('firstname') . ' ' . $request->input('lastname'),
            'fb_messenger' => $request->input('messenger'),
            'address' => $request->input('address'),
            'cp_number' => preg_replace('/^0/', '+63', $request->input('phone')),
            'updated_at' => now(),
        ]);
    
        return response()->json([
            'success' => true,
            'message' => 'Personal information updated successfully!',
        ]);
    }

    public function edit_email(Request $request)
    {
        if ($request->has('email')) {
            $validator = Validator::make($request->only('email'), [
                'email' => 'required|email|unique:users,email',
            ]);
    
            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'errors' => $validator->errors(),
                ], 422); // 422 is the Unprocessable Entity status code
            }
    
            $user = DB::table('users')->where('id', Auth::user()->id)->update([
                'email' => $request->email,
            ]);
    
            if ($user) {
                DB::table('clients')->where('user_id', Auth::user()->id)->update([
                    'email_address' => $request->input('email'),
                    'updated_at' => Carbon::now(),
                ]);
            }
    
            return response()->json([
                'status' => 'success',
                'message' => 'Email saved successfully!',
            ]);
        }
    }


    public function edit_username(Request $request)
    {
        if ($request->has('username')) {
            $validator = Validator::make($request->only('username'), [
                'username' => 'required|unique:users,username',
            ]);
    
            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'errors' => $validator->errors(),
                ], 422);
            }
    
            $user = DB::table('users')->where('id', Auth::user()->id)->update([
                'username' => $request->username,
            ]);
    
            return response()->json([
                'status' => 'success',
                'message' => 'Username saved successfully!',
            ]);
        }
    }



    public function edit_password(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'old_password' => 'required',
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }
    
        $userinfo = Auth::user();
    
        // Retrieve the user's current password from the database
        $currentPassword = User::where('id', $userinfo->id)->value('password');
    
        // Check if the old password matches the stored current password
        if (!Hash::check($request->old_password, $currentPassword)) {
            return response()->json([
                'status' => 'error',
                'errors' => [
                    'old_password' => 'The old password is incorrect.',
                ]
            ], 422);
        }
    
        // Update the password
        $user = User::find($userinfo->id);
        $user->password = Hash::make($request->new_password);
        $user->save();
    
        return response()->json([
            'status' => 'success',
            'message' => 'Password updated successfully!'
        ]);
    }



    public function edit_profile(Request $request)
    {
        $id = Auth::user()->id;
        $user = User::findOrFail($id);
    
        // Validate profile image
        $validator = Validator::make($request->all(), [
            'profile' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
    
        if ($request->hasFile('profile')) {
            $image = $request->file('profile');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('assets/user/uploads'), $imageName);
    
            // Delete the old profile image (if it exists)
            if (!is_null($user->profile) && file_exists(public_path($user->profile)) && is_file(public_path($user->profile))) {
                unlink(public_path($user->profile));
            }
    
            $user->profile = 'assets/user/uploads/' . $imageName;
            $user->save();
        }
    
        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully!',
        ]);
    }

   
   
   
}
