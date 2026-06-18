<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\File; 

use App\Models\Categorys;
use App\Models\Channels;

class CategorysController extends Controller
{
    public function index()
    {
        $perPage = request('per_page', 10);
        $page = request('page', 1);

        if (auth()->user() && auth()->user()->role == 1) {
            $categorys = Categorys::all();
            $channels = Channels::all();

            $categorys = paginateCollection($categorys, $perPage, $page);

            return view('dashboard', compact('categorys', 'channels'));
        }

        return redirect('login');
    }

    //for category add
    public function add(Request $request)
    {
        if (!auth()->user() || auth()->user()->role != 1) {
            return redirect('login');
        }

        $new_category = [
            'name' => $request->input('name'),
            'channel_id' => $request->input('channel_id'),
            'order_no' => $request->input('order_no'),
        ];
        
        $category = Categorys::create($new_category);

        $directoryPath = public_path("uploads");
        if (!File::exists($directoryPath)) {
            File::makeDirectory($directoryPath, 0755, true);
        }

        if($request->hasFile('file')){
            $fileName = $request->file('file')->getClientOriginalName();
            $request->file('file')->move($directoryPath . "/", $category->id . "-" . $fileName);

            $category->file = "/uploads/" . $category->id . "-" . $fileName;
            $category->save();
        }
    
        return redirect()->back()->with('success', 'Audio added successfully!');

    }

    //for category edit
    public function edit(Request $request)
    {
        if (!auth()->user() || auth()->user()->role != 1) {
            return redirect('login');
        }

        $category = Categorys::find($request->input('cat_id'));

        if(!$category){
            abort(404);
        }

        $category->name = $request->input('nw_name');
        $category->channel_id = $request->input('nw_channel_id');
        $category->order_no = $request->input('nw_order_no');

        $directoryPath = public_path("uploads");
        if (!File::exists($directoryPath)) {
            File::makeDirectory($directoryPath, 0755, true);
        }

        if($request->hasFile('nw_file')){
            $fileName = $request->file('nw_file')->getClientOriginalName();
            $request->file('nw_file')->move($directoryPath . "/", $category->id . "-" . $fileName);
            $file = "/uploads/" . $category->id . "-" . $fileName;

            $category->file = $file;
        }

        $category->save();
    
        return redirect()->back()->with('success', 'Channel updated successfully!');

    }

    /*public function delete($id)
    {
        $category = Categorys::find($id);

        if ($category && auth()->user()->id == $category->user_id) {
            $category->delete();
            return redirect()->back()->with('success', 'Category deleted successfully.');
        } else {
            return redirect()->back()->with('error', 'Category not found.');
        }
    }*/


    // for API
    public function get_categories(Request $request)
    {
        return Categorys::query()->get()->map(function ($category) {
            $category->file = $category->file ? url($category->file) : null;
            return $category;
        });
    }
}