<?php
 
namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\ResetPasswordMail;

use App\Http\Controllers\Controller;
use App\Models\Account;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm() {
        return view('auth.forgotPassword');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $account = Account::where('email', $request->email)->first();

        if (!$account) {
            return back()->with('error', 'Email not found.');
        }

        $token = Str::random(64);

        DB::table('password_resets')->where('email', $account->email)->delete();

        DB::table('password_resets')->updateOrInsert([
            'email' => $account->email,
            'token' => $token,
            'created_at' => now()
        ]);

        Mail::to($account->email)->send(new ResetPasswordMail($account, $token));

        return redirect()->route('index')->with('status', 'We emailed you a password reset link!');
    }
}