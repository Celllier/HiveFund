<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\View\View;

use App\Models\Account;
use App\Models\User;    
use App\Http\Requests\RegisterUserRequest;


class RegisterController extends Controller
{
    /**
     * Show the user registration form.
     */
    public function showRegistrationForm(): View
    {
        // Render the registration view.
        return view('auth.register');
    }


    public function register(RegisterUserRequest $request)
    {
        $validated = $request->validated();

        $account = Account::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'status' => 'active'
        ]);

        User::create([
            'id' => $account->id,                 
            'date_of_birth' => $validated['birth_date'],
        ]);

        $isAdmin = $request->boolean('created_by_admin');

        if ($isAdmin) {
            return redirect()->route('admin.dashboard')
                    ->withSuccess('User created successfully');
        }

        $credentials = $request->only('email', 'password');
        Auth::attempt($credentials);

        $request->session()->regenerate();

        return redirect()->route('index')
            ->withSuccess('You have successfully registered & logged in!');
    }
}
