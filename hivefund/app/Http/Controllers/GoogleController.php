<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Storage;


class GoogleController extends Controller
{
    public function redirect() {
        return Socialite::driver('google')->redirect();
    }

    public function callbackGoogle() {

        $google_user = Socialite::driver('google')->stateless()->user();
        $user = Account::where('google_id', $google_user->getId())->first();
        
        // If the user does not exist, create one
        if (!$user) {

            // Store the provided name, email, and Google ID in the database
            $new_account = Account::create([
                'name' => $google_user->getName(),
                'email' => $google_user->getEmail(),
                'google_id' => $google_user->getId(),
                'status' => 'active',
            ]);

            $new_user = User::create([
                'id' => $new_account->id,
            ]);
            
            Auth::login($new_account);

            // Upload google avatar
            $filename = app(FileController::class)->uploadGoogleAvatar($google_user->getAvatar());
            $new_account->profile_picture_path = $filename;
            $new_account->save();

        // Otherwise, simply log in with the existing user
        } else {
            Auth::login($user);
        }

        // After login, redirect to homepage
        return redirect()->route('index')
            ->withSuccess('You have successfully registered & logged in!');
    }


}
