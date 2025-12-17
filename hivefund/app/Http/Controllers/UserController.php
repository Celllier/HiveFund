<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\Campaign;

use Carbon\Carbon;


use Illuminate\Support\Facades\DB;


class UserController extends Controller
{

    private function getDefaultUsers(Request $request) {
        $q = $request->query('q', '');
        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 0);
        $users = User::query()
                ->join('account', 'users.id', '=', 'account.id')
                ->orderBy('account.creation_date', 'desc')
                ->limit($limit)
                ->offset($offset)
                ->select('users.*')
                ->get();

        return $users;
    }

    private function getFtsUsers(Request $request) {
        $q = $request->query('q', '');
        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 0);

        $ids = DB::table('account')
                ->join('users', 'account.id', '=', 'users.id')
                ->whereRaw("tsvectors @@ plainto_tsquery('english', ?)", [$q])
                ->orderByRaw("ts_rank(tsvectors, plainto_tsquery('english', ?)) DESC", [$q])
                ->limit($limit)
                ->offset($offset)
                ->pluck('account.id');

        return User::whereIn('id', $ids)->get();
    }

    public function index(Request $request) {
        $q = $request->query('q', '');
        if (empty($q)) $users = $this->getDefaultUsers($request);
        else $users = $this->getFtsUsers($request);

        $results = [];
        foreach ($users as $user) {
            $results[] = [
                'id' => $user->id,
                'name' => $user->account->name,
                'photo' => $user->account->getProfilePictureUrlAttribute(),
            ];
        }

        return response()->json($results);
    }


    public function show($id) {

        $account = Account::with('user')->findOrFail($id);
        //$account->load('user');
        $user = $account->user ?? null;

        $profilePicturePath = $account->profile_picture_url;

        $myCampaigns = Campaign::with(['photos', 'owner'])->where('id_user', $account->id)->get();
        
        $supportedCampaigns = Campaign::whereHas('contributions', function($query) use($account){
            $query->where('id_user', $account->id);
        })->with('photos', 'owner')->get();
        
        $user->load('favoriteCampaigns.photos', 'favoriteCampaigns.owner');

        return view('pages.profile', [
            'account' => $account,
            'user' => $user,
            'myCampaigns' => $myCampaigns,
            'supportedCampaigns' => $supportedCampaigns,
            'profilePicturePath' => $profilePicturePath,
            'favoriteCampaigns' => $user->favoriteCampaigns
        ]);

    }

    public function edit($id){
        $account = Account::with('user')->findOrFail($id);
        //$account = Auth::user();
        //$account->load('user');
        $user = $account->user ?? null;

        if(Auth::id() !== $account->id && !Auth::user()->isAdmin()){
            abort(403);
        }

        return view('pages.edit-profile', [
            'account' => $account,
            'user' => $user,
        ]);
    }


    public function update(Request $request, $id){

        $account = Account::with('user')->findOrFail($id);
        $user = $account->user ?? null;

        if(Auth::id() !== $account->id && !Auth::user()->isAdmin()){
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255|unique:account,email,' . $account->id,
            'description' => 'nullable|string|max:1000',
            'date_of_birth' => 'nullable|date',
            'profile_picture' => 'nullable|image|max:2048',
            'password' => 'nullable|current_password',
            'new_password' => 'nullable|string|min:8|confirmed'

        ]);

        $account->update([
            'name' => $validated['name'] ?? $account->name,
            'email' => $validated['email'] ?? $account->email,
            'description' => $validated['description'] ?? $account->description,
        ]);

        if(isset($validated['date_of_birth'])){
            $user->date_of_birth = Carbon::parse($validated['date_of_birth']);
            $user->save();

        }

        if($request->filled('password') && $request->filled('new_password')){
            if(Hash::check($request->password, $account->password)){
                $account->password = bcrypt($request->new_password);
                $account->save();
            }else{
                return back()->withErrors(['password' => 'The current password is incorrect.']);
            }
        }

        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            app(FileController::class)->uploadFile('profile', $account->id, $file);
        }

        return redirect()->route('users.show', ['id' => $account->id])->with('success', 'Profile updated!');

    }

    public function destroy(Request $request, $id){

        $user = User::findOrFail($id);
        $account = $user->account;

        if(Auth::id() !== $account->id && !Auth::user()->isAdmin()){
            abort(403, 'This action is unauthorized.');
        }

        try{
            DB::transaction(function() use ($user, $account){

                $account->update([
                    'name' => 'User' . $user->id,
                    'email' => 'deleted' . $user->id,
                    'password' => 'deleted',
                    'description' => 'deleted',
                    'profile_picture_path' => null,
                    'status' => 'deleted'
                ]);

                $user->update([
                    'date_of_birth' => '1900-01-01',
                ]);

                $user->favoriteCampaigns()->detach();

                $user->campaigns()->each(function($campaign){
                    $campaign->deleteCompletely();
                });


            });
        


            if(Auth::id() === $account->id){

                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect('/')->with('success', 'Your account has been deleted successefully!');
            }
            return redirect()->route('index')->with('success', 'The user account has been deleted successfully!');

        } catch(\Exception $e){
            Log::error($e->getMessage());

            return back()->with('error', 'An error occurred.' . $e->getMessage());
        }
        
    }

}
