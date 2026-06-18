<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Carbon\Carbon;
use Illuminate\Support\Facades\File; 

use App\Models\Exam_results;
use App\Models\Tuition_classs;

class Exam_resultsController extends Controller
{
    public function index()
    {
        $perPage = request('per_page', 10);
        $page = request('page', 1);
        $month = request('month', '');

        if(!auth()->user()){
            return redirect('login');
        }
        
        if(!request('class_id')){
            return abort('404');
        }
        
        $auth_user = auth()->user();
        $class_id = request('class_id');
        $stu_id = request('stu_id');
        
        $results = $auth_user->isSupAdmin || $auth_user->isTMaster ? Exam_results::where('tuition_class_id', $class_id)->get() : $auth_user->exam_results()->where('tuition_class_id', $class_id)->get();
        $results = paginateCollection($results, $perPage, $page);
        
        $examResults = [];
        if(auth()->user()->isStudent){
            $examResults = $auth_user->exam_results()->where('tuition_class_id', $class_id)->orderBy('year', 'asc')->orderBy('term', 'asc')->get(['term', 'year', 'marks']);
        } else {
            $examResults = Exam_results::where('tuition_class_id', $class_id)->where('user_id', $stu_id)->orderBy('year', 'asc')->orderBy('term', 'asc')->get(['term', 'year', 'marks']);
        }

        return view('dashboard', compact('results', 'examResults'));
    }

    //for class add
    public function add(Request $request)
    {
        if (!auth()->user()) {
            return redirect('login');
        }
        
        $class = Tuition_classs::find($request->input('class_id'));
        
        if(!$class){
            abort('404');
        }

        $new_result = [
            'tuition_class_id' => $class->id,
            'user_id' => auth()->user()->id,
            'year' => $request->input('year'),
            'term' => $request->input('term'),
            'marks' => $request->input('marks'),
        ];
        
        $result = Exam_results::create($new_result);
        
        if($request->hasFile('file')){
            $directoryPath = public_path("uploads/exam-results");
            if (!File::exists($directoryPath)) {
                File::makeDirectory($directoryPath, 0755, true);
            }
            
            $fileName = $request->file('file')->getClientOriginalName();
            $request->file('file')->move("$directoryPath/$class->id/", $fileName);

            $result->file = "/uploads/exam-results/$class->id/" . $fileName;
        }
        
        $result->save();
    
        return redirect()->back()->with('success', 'Result added successfully!');

    }

    //for class edit
    public function edit(Request $request)
    {
        if (!auth()->user()) {
            return redirect('login');
        }

        $result = Exam_results::find($request->input('res_id'));

        if(!$result){
            abort('404');
        }

        $result->year = $request->input('nw_year');
        $result->term = $request->input('nw_term');
        $result->marks = $request->input('nw_marks');
        
        if($request->hasFile('nw_file')){
            $directoryPath = public_path("uploads/exam-results");
            if (!File::exists($directoryPath)) {
                File::makeDirectory($directoryPath, 0755, true);
            }
            
            $fileName = $request->file('nw_file')->getClientOriginalName();
            $request->file('nw_file')->move("$directoryPath/$class->id/", $fileName);

            $result->file = "/uploads/exam-results/$class->id/" . $fileName;
        }
        
        $result->save();
    
        return redirect()->back()->with('success', 'Result updated successfully!');

    }
}