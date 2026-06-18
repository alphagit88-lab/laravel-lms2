<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\User;
use App\Models\Class_admissions;

use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()) {
            
            $user = auth()->user();

            if(request()->routeIs('dashboard')) {
                if (auth()->user()->isSupAdmin) {
                    
                    $totalUsers = User::where('role', '!=', '1')->count();
                    $totalMasters = User::where('role', '3')->count();
                    $totalStudents = User::where('role', '5')->count();
                    $pendingApprovals = Class_admissions::whereNull('approved')->count();
                    
                    return view('dashboard', compact('totalUsers', 'totalMasters', 'totalStudents', 'pendingApprovals'));
                    
                } elseif (auth()->user()->isTMaster) {
                    
                    $classes = $user->tuition_classs()->withCount('students')->get();
                    $currentDay = now()->format('l');
                    $currentTime = now()->format('H:i');
                    $upcomingClasses = $user->tuition_classs()
                        ->where('day', $currentDay)
                        ->where('start_time', '>', $currentTime)
                        ->orderBy('start_time')
                        ->take(3)
                        ->get();
                
                    $pendingAdmissions = $user->class_admissions()->whereNull('approved')->latest()->take(3)->get();
                
                    return view('dashboard', compact('classes', 'pendingAdmissions', 'upcomingClasses'));
                    
                } elseif (auth()->user()->isStudent) {
                    
                    $joinedClasses = /*$user->student_classs()->with('master')->latest()->take(2)->get()*/ $user->stu_filtered_classes;
                    $pendingClasses = $user->class_admissions()->whereNull('approved')->latest()->take(2)->get();
                
                    return view('dashboard', compact('joinedClasses', 'pendingClasses'));
                    
                }
            }

            return view('dashboard');
        }

        // Auth::logout();
        return redirect('login');
    }
}
