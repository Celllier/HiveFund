<?php

namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\View\View;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use App\Models\Account;
use App\Models\Organization;
use App\Http\Requests\RegisterOrgRequest;

class OrgRegisterController extends Controller
{
    public function showRegistrationForm(): View
    {
        return view('auth.orgRegister');
    }

    public function register(RegisterOrgRequest $request) {

        $validated = $request->validated();

        $account = Account::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'status' => 'active'
        ]);

        Organization::create([
            'id' => $account->id, 
            'registration_number' => $validated['registration_number'],
            'contact_email' => $validated['contact_email'],
            'address' => $validated['address'],
            'established_year' => $validated['established_year'],
        ]);


        $credentials = $request->only('email', 'password');
        Auth::attempt($credentials);

        $request->session()->regenerate();

        return redirect()->route('index')
            ->withSuccess('You have successfully registered & logged in!');
    }

}
