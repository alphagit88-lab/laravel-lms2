<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Carbon\Carbon;
use Illuminate\Support\Facades\File; 

use App\Models\Tuition_classs;
use App\Models\Class_admissions;
use App\Models\Class_contents;
use App\Models\User;

class Tuition_classsController extends Controller
{
    public function index()
    {
        $perPage = request('per_page', 10);
        $page = request('page', 1);
        $month = request('month', '');

        if(!auth()->user()){
            abort(404);
        }
        
        $auth_user = auth()->user();
        
        if(request()->has('admissions')){
            
            $admissions = $auth_user->isSupAdmin ? Class_admissions::all() : $auth_user->tuition_classs()->with('class_admissions')->get()->pluck('class_admissions')->flatten();
            $admissions = paginateCollection($admissions, $perPage, $page);
            
            return view('dashboard', compact('admissions'));
            
        } elseif(request()->has('view')){
            
            $class = Tuition_classs::findOrFail(request()->input('view'));
            
            if($auth_user->isStudent){
                $req_month = $month ? Carbon::parse($month)->month : now()->month;
                $req_year = $month ? Carbon::parse($month)->year : now()->year;
                
                $class_contents = $class->class_contents()
                    ->whereMonth('date', $req_month)
                    ->whereYear('date', $req_year)
                    ->orderBy('date', 'asc')
                    ->get()
                    ->filter(function ($content) {
                        $authId = (string) auth()->id();
                        $students = $content->students_arr ? json_decode($content->students_arr, true) : null;
                
                        $isStudentIncluded = !$students || in_array($authId, $students);
                        $isScheduledForToday = !$content->scheduled || Carbon::parse($content->date)->isToday();
                
                        return $isStudentIncluded && $isScheduledForToday;
                    })
                    ->groupBy(function ($content) {
                        return Carbon::parse($content->date)->format('Y-m-d');
                    });
                $class_contents = paginateCollection($class_contents, $perPage, $page);
                return view('dashboard', compact('class', 'class_contents'));
            }
            
            if(request()->has('students') && !$auth_user->isStudent){
                $c_students = $class->students;
                $c_students = paginateCollection($c_students, $perPage, $page);
                $students = User::where('role', 5)->orderBy('name')->get();
                
                return view('dashboard', compact('class', 'students', 'c_students'));
            }
            
            if(request()->has('contents') && !$auth_user->isStudent){
                $class_contents = $class->class_contents;
                $class_contents = paginateCollection($class_contents, $perPage, $page);
                return view('dashboard', compact('class', 'class_contents'));
            }
            
        }
        
        $masters = $auth_user->isSupAdmin || $auth_user->isTMaster ? User::where('role', 3)->orderBy('name')->get() : [];
        $classes = $auth_user->isSupAdmin || $auth_user->isStudent ? Tuition_classs::all() : $auth_user->tuition_classs;
        $classes = paginateCollection($classes, $perPage, $page);

        return view('dashboard', compact('classes', 'masters'));

        return redirect('login');
    }

    //for class add
    public function add(Request $request)
    {
        if (!auth()->user() || (!auth()->user()->isSupAdmin && !auth()->user()->isTMaster)) {
            return redirect('login');
        }

        $new_class = [
            'subject' => $request->input('subject'),
            'grade' => $request->input('grade'),
            'medium' => $request->input('medium'),
            'color' => $request->input('color'),
            'day' => $request->input('day'),
            'start_time' => $request->input('start_time'),
            'user_id' => $request->input('master'),
        ];
        
        Tuition_classs::create($new_class);
    
        return redirect()->back()->with('success', 'Class added successfully!');

    }

    //for class edit
    public function edit(Request $request)
    {
        if (!auth()->user() || (!auth()->user()->isSupAdmin && !auth()->user()->isTMaster)) {
            return redirect('login');
        }

        $class = Tuition_classs::find($request->input('cl_id'));

        if(!$class || (auth()->user()->isTMaster && auth()->user()->id != $class->user_id)){
            abort(404);
        }

        $class->subject = $request->input('nw_subject');
        $class->grade = $request->input('nw_grade');
        $class->medium = $request->input('nw_medium');
        $class->color = $request->input('nw_color');
        $class->day = $request->input('nw_day');
        $class->start_time = $request->input('nw_start_time');
        $class->save();
    
        return redirect()->back()->with('success', 'Class updated successfully!');

    }
    
    //for class add contents
    public function add_contents(Request $request)
    {
        if (!auth()->user() || (!auth()->user()->isSupAdmin && !auth()->user()->isTMaster)) {
            return redirect('login');
        }
        
        $class_id = $request->input('class_id');

        $new_content = [
            'tuition_class_id' => $class_id,
            'title' => $request->input('title'),
            'date' => $request->input('date'),
            'type' => $request->input('type'),
            'remark' => $request->input('type') == 'URL' ? $request->input('remark') : null,
            'scheduled' => $request->input('scheduled') ?? null,
            'students_arr' => $request->input('students'),
        ];
        
        $content = Class_contents::create($new_content);
        
        if($request->hasFile('file')){
            $directoryPath = public_path("uploads/class-contents");
            if (!File::exists($directoryPath)) {
                File::makeDirectory($directoryPath, 0755, true);
            }
            
            $fileName = $request->file('file')->getClientOriginalName();
            $request->file('file')->move("$directoryPath/$class_id/", $fileName);

            $content->url = "/uploads/class-contents/$class_id/" . $fileName;
        } else {
            $content->url = $request->input('url') ?? null;
        }
        
        $content->save();
    
        return redirect()->back()->with('success', 'Content added successfully!');

    }
    
    //for class edit contents
    public function edit_contents(Request $request)
    {
        if (!auth()->user() || (!auth()->user()->isSupAdmin && !auth()->user()->isTMaster)) {
            return redirect('login');
        }
        
        $content = Class_contents::find($request->input('con_id'));
        $class_id = $content->tuition_class_id;

        $content->title = $request->input('nw_title');
        $content->date = $request->input('nw_date');
        $content->type = $request->input('nw_type');
        $content->remark = $request->input('nw_type') == 'URL' ? $request->input('nw_remark') : null;
        $content->scheduled = $request->input('nw_scheduled') ?? null;
        $content->students_arr = $request->input('nw_students') ?? null;
        
        if($request->hasFile('nw_file')){
            $directoryPath = public_path("uploads/class-contents");
            if (!File::exists($directoryPath)) {
                File::makeDirectory($directoryPath, 0755, true);
            }
            
            $fileName = $request->file('nw_file')->getClientOriginalName();
            $request->file('nw_file')->move("$directoryPath/$class_id/", $fileName);

            $content->url = "/uploads/class-contents/$class_id/" . $fileName;
        } else {
            $content->url = $request->input('nw_url') ?? null;
        }
        
        $content->save();
    
        return redirect()->back()->with('success', 'Content updated successfully!');

    }

    
    // for adding students to class - sup admin
    public function add_to_class(Request $request)
    {
        if (!auth()->user() || !auth()->user()->isSupAdmin) {
            return redirect('login');
        }
        
        $students = $request->input('students');
        $class = Tuition_classs::findOrFail($request->input('class'));

        if ($class && is_array($students) && count($students) > 0) {
            
            $class->students()->syncWithoutDetaching($students);
            
            foreach($students as $st_id){
                $student = User::find($st_id);
                $student->class_admissions()->where('tuition_class_id', $class->id)->update(['approved' => 1]);
            }
            
            return redirect()->back()->with('success', 'Students added successfully.');
            
        } else {
            return redirect()->back()->with('error', 'Something went wrong.');
        }
    }
    
    public function join($id)
    {
        $class = Tuition_classs::find($id);
        $user = auth()->user();

        if ($class && $user->isStudent) {
            if($user->class_admissions()->where('tuition_class_id', $class->id)->exists() || $user->student_classs()->wherePivot('tuition_class_id', $class->id)->exists()){
                return redirect()->back()->with('success', 'Already Joined.');
            }
        
            $new_admission = [
                'tuition_class_id' => $id,
                'user_id' => $user->id,
            ];
            
            Class_admissions::create($new_admission);
            
            return redirect()->back()->with('success', 'Join request submitted successfully.');
        } else {
            return redirect()->back()->with('error', 'Something went wrong.');
        }
    }
    
    public function join_approve($id)
    {
        $class_ad = Class_admissions::find($id);
        $class = $class_ad ? $class_ad->tuition_class : null;
        $user = auth()->user();

        if ($class && ($user->isTMaster || $user->isSupAdmin)) {
            $class_ad->student->student_classs()->syncWithoutDetaching([$class->id]);
            $class_ad->update(['approved' => 1]);
            
            return redirect()->back()->with('success', 'Join request approved successfully.');
        } else {
            return redirect()->back()->with('error', 'Something went wrong.');
        }
    }

    /*public function delete($id)
    {
        $class = Tuition_classs::find($id);

        if ($class && auth()->user()->id == $class->user_id) {
            $class->delete();
            return redirect()->back()->with('success', 'Class deleted successfully.');
        } else {
            return redirect()->back()->with('error', 'Class not found.');
        }
    }*/
}