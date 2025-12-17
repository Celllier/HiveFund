<?php
 
namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

use App\Mail\ResetPasswordMail;
use App\Http\Controllers\Controller;
use App\Models\Account;

class ResetPasswordController extends Controller
{
    public function showResetForm($token) {
        return view('auth.resetPassword', compact('token'));
    }

    public function reset(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
            'token' => 'required'
        ]);

        $check = DB::table('password_resets')->where([
            'email' => $request->email,
            'token' => $request->token
        ])->first();

        if (!$check) {
            return back()->with('error', 'Invalid token.');
        }

        Account::where('email', $request->email)->update([
            'password' => Hash::make($request->password)
        ]);

        DB::table('password_resets')->where(['email' => $request->email])->delete();

        return redirect()->route('login')->with('status', 'Password changed successfully!');
    }

}