<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{

    public function index()
    {
        $students = Student::all();
        return view('admin/student/index', compact('students'));
    }


    public function add(Request $request)
    {
        if ($request->input()) {

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:students,email',
                'mobile' => 'required',
                'gender' => 'required|in:Male,Female',
                'hobbies' => 'nullable|array',
                'hobbies.*' => 'string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);

            $student = new Student();
            $student->name = $request->name;
            $student->email = $request->email;
            $student->mobile = $request->mobile;
            $student->gender = $request->gender;
            $student->hobbies = implode(',', $request->hobbies ?? []);

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('students_images'), $imageName);
                $student->image = $imageName;
            }
            $student->save();
            return redirect()->route('students-view');
        }
        
        return view('admin/student/add');
    }

    public function edit($id, Request $request)
    {
        $student = Student::find($id);
        $oldImage = $student->image;
        if ($request->input()) {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email',
                'mobile' => 'required',
                'gender' => 'required|in:Male,Female',
                'hobbies' => 'nullable|array',
                'hobbies.*' => 'string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);
            $student->name = $request->name;
            $student->email = $request->email;
            $student->mobile = $request->mobile;
            $student->gender = $request->gender;
            $student->hobbies = implode(',', $request->hobbies ?? []);
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('students_images'), $imageName);
                $student->image = $imageName;

                $ImagePath = public_path('students_images/' . $oldImage);
                unlink($ImagePath);
            }
            $student->save();
            return redirect()->route('students-view');
        }
        return view('admin/student/edit', compact('student'));
    }



    public function delete($id)
    {
        $student = Student::find($id);
        $student->delete();
        return redirect()->route('students-view');
    }
}
