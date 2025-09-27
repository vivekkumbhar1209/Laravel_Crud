<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Student;



class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function welcome()
    {
        return view('welcome');
    }

    public function upload(Request $request)
    {
        $student = new student;

        $student->name=$request->name;
        $student->email=$request->email;

        $image=$request->file;

        if($image)
        {
        $imagename=time().'.'.$image->getClientOriginalExtension();
        $request->file->move('studentimage',$imagename);
        $student->image=$imagename;


        }

      

        $student->save();

        return redirect()->back();

    }
    public function view()
    {
        $data = student::all();

        return view('display', compact('data'));
    }

    public function delete($id)
    {
        $data = student::find($id);

        $data->delete();

        return redirect()->back();
    }

    public function search(Request $request)
    {
        $searchtext = $request->search;

        $data = student::where('name','LIKE',"%$searchtext%")-> orwhere('email','Like',"%$searchtext%")->get();

        return view('display', compact('data'));
    }

    public function update_view($id)
    {
        $data = student::find($id);

        return view('update_page', compact('data'));
    }

    public function update(Request $request, $id)
{
    $student = Student::find($id);

    $student->name = $request->name;
    $student->email = $request->email;

    // check if new image uploaded
    if ($request->hasFile('file')) {
        $image = $request->file('file');
        $imagename = time().'.'.$image->getClientOriginalExtension();
        $image->move(public_path('studentimage'), $imagename);

        // update image
        $student->image = $imagename;
    }

    $student->save();

    return redirect()->back()->with('success', 'Student updated successfully!');
}
}