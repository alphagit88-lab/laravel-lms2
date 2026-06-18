<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

use App\Models\User;
use App\Models\Channels;
use App\Models\Play_logs;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;

class UsersController extends Controller
{
    //views for par
    public function index()
    {
        if (!auth()->user()) {
            return redirect('login');
        }

        $perPage = request('per_page', 10);
        $page = request('page', 1);

        $type = request('type', '');
        $type = ( $type == 'equip' ? 'Equipment' : ( $type == 'f_tank' ? 'Fuel Tank' : ( $type == 'pump' ? 'Pump' : ( $type == 'general' ? 'General' : '' ))));
        $store = request('store', '');
        $s = request('s', '');
        $fltRole = request('role', '');
        $dateRange  = request('d_range', '');
        
        $role = auth()->user()->role;
        
        if (Route::is('my-profile')) {
            $user = auth()->user();
            if($user->isStudent){
                return view('dashboard', compact('user'));
            }
            
            return redirect()->route('dashboard', compact('user'));
        }
        
        if ( $role < 3 ) {
            
            if (request()->has('add')) {
                return view('dashboard');
            }
            
            if (request()->has('edit')) {
                if (request()->filled('edit')) {
                    $userId = request()->input('edit');
                    $user = User::find($userId);

                    if ( $role < $user->role || auth()->user()->id == $userId || $role == 1 ) {
                        return view('dashboard', compact('user'));
                    }
                }
                
                return abort(404);
            }
            
            $users = filterRecords(User::class, null, $type, $store, $s, $fltRole);
            
            $users = $users->sortBy('name');

            $users = paginateCollection($users, $perPage, $page);

            return view('dashboard', compact('users'));

        }

        return redirect('login');
    }

    //for user switcher
    public function switch_to($id){
        if(Auth::check() && Auth::user()->role == 1){
            $auth_user = Auth::user();
            $req_user = User::find($id);

            if($req_user->role == 6){
                $auth_user->switch_as = $id;
                $auth_user->save();
                return redirect()->route('dashboard');
            }
        }

        return abort(404);
    }

    //for user add
    public function add(Request $request)
    {
        if (!auth()->user()) {
            return redirect('login');
        }
        
        $role = auth()->user()->role;

        if ( $role < 3 ) {
            
            try {
                
                $rules = [
                    'role' => 'required|in:1,3,5',
                ];
                
                if($request->input('email')){
                    if(User::where('email', $request->input('email'))->first()){
                        return redirect()->back()->with('error', 'Email is already exist!');
                    }
                }
                
                $request->validate($rules);
    
                $new_user_data = [
                    'name' => $request->input('name'),
                    'email' => $request->input('email'),
                    'phone' => $request->input('phone'),
                    'password' => Hash::make($request->input('password')),
                ];
                
                if($role > $request->input('role')) {
                    return redirect()->back()->with('error', 'Access denied');
                } elseif ($role == 3 && $request->input('role') == 1) {
                    $new_user_data['role'] = 3;
                } else {
                    $new_user_data['role'] = $request->input('role');
                }
                
                $user = User::create($new_user_data);

                if($user->isStudent) {
                    $user->user_metas()->updateOrCreate(
                        ['user_id' => $user->id],
                        [
                            'grade' => $request->input('grade'),
                            'school' => $request->input('school'),
                            'birthday' => $request->input('birthday'),
                            'guardian' => $request->input('guardian'),
                        ]
                    );
                }
                
                return redirect()->back()->with('success', 'New user created successfully!');
                
            } catch (Exception $e) {
                
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
                
            }
        } else {
            return redirect('login');
        }
    }

    //for user edit
    public function edit(Request $request)
    {
        if (!auth()->user()) {
            return redirect('login');
        }
        
        $auth_user = auth()->user();
        $role = $auth_user->role;
        
        if ( $role < 3 || ($auth_user->isStudent && $auth_user->id == $request->input('u_id')) ) {
            try {
                
                $user_id = $request->input('u_id');
                $user = User::find($user_id);
                
                if ($role > $request->input('role')) {
                    return redirect()->back()->with('error', 'Access denied');
                }
        
                $rules = [
                    'role' => 'required|in:1,3,5',
                ];
                
                if($request->input('email')){
                    $curr_urs = User::where('email', $request->input('email'))->first();
                    if($curr_urs && $curr_urs->id != $user_id){
                        return redirect()->back()->with('error', 'Email is already exist!');
                    }
                }
                
                $request->validate($rules);
        
                $user->name = $request->input('name');
                $user->email = $request->input('email');
                $user->phone = $request->input('phone');
        
                if ($request->filled('password')) {
                    $user->password = Hash::make($request->input('password'));
                }
    
                if ( $role == 3 && $request->input('role') == 1 ) {
                    $user->role = 3;
                } else {
                    $user->role = $request->input('role');
                }

                if($user->isStudent) {
                    $user->user_metas()->updateOrCreate(
                        ['user_id' => $user->id],
                        [
                            'grade' => $request->input('grade'),
                            'school' => $request->input('school'),
                            'birthday' => $request->input('birthday'),
                            'medium' => $request->input('medium'),
                            'guardian' => $request->input('guardian'),
                        ]
                    );
                }
                
                if($request->hasFile('prof_pic')){
                    $directoryPath = public_path("uploads/prof-pics");
                    if (!File::exists($directoryPath)) {
                        File::makeDirectory($directoryPath, 0755, true);
                    }
                    
                    $fileName = $user->id . $request->file('prof_pic')->getClientOriginalExtension();
                    $request->file('prof_pic')->move("$directoryPath/", $fileName);
        
                    $user->prof_pic = "/uploads/prof-pics/" . $fileName;
                }
        
                $user->save();
                
                return redirect()->back()->with('success', 'User updated successfully!');
                
            } catch (QueryException $e) {
                
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
                
            } catch (Exception $e) {

                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
                
            }
        } else {
            return redirect('login');
        }
    }

    //for my profile
    /*public function my_profile(Request $request)
    {
        if (!auth()->user()) {
            return redirect('login');
        }
        
        $user = auth()->user();
        $role = auth()->user()->role;
        
        if($role > 4){
            return abort(404);
        }

        $rules['email'] = $user->email != $request->input('email') ? 'required|string|email|max:50|unique:users' : '';
    
        $user->name = $request->input('name');
        $user->bus_no = $request->input('bus_no');
        $user->email = $request->input('email');

        $user->phone = $request->input('phone');
    
        if ($request->filled('password')) {
            $user->password = Hash::make($request->input('password'));
        }
    
        $user->save();
    
        return redirect()->back()->with('success', 'Profile updated successfully!');
    }*/
    
    //for user deactivate
    public function deactivate($id)
    {
        if (!auth()->user()) {
            return redirect('login');
        }

        if (auth()->user()->role != 1) {
            return abort(404);
        }
        
        $user = User::find($id);

        if($user){
            $user->deleted = 'yes';
            $user->save();
        }
    
        return redirect()->back()->with('success', 'User deactivated successfully!');

    }
    
    //for user reactivate
    public function reactivate($id)
    {
        if (!auth()->user()) {
            return redirect('login');
        }

        if (auth()->user()->role != 1) {
            return abort(404);
        }
        
        $user = User::find($id);

        if($user){
            $user->deleted = null;
            $user->save();
        }
    
        return redirect()->back()->with('success', 'User reactivated successfully!');

    }


    // For API
    public function add_play_log()
    {
        $user = Auth::user();
        $new_play_log = [
            'user_id' => $user->id,
        ];
        
        Play_logs::create($new_play_log);

        return response()->json(['message' => 'Reported successfully']);
    }
    
    public function logout()
    {
        $user = Auth::user();
        $user->tokens()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }
    
}