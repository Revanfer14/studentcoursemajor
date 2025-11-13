<?php

namespace App\Http\Controllers;

use App\Models\Major;
use App\Models\Student;
use Illuminate\Http\Request;

class PageController extends Controller
{

    public function index()
    {
        $students = Student::with('major')->orderBy('students_nim', 'asc')->paginate(10);

        return view('pages.home', compact('students'));
    }

    public function show(string $id)
    {
        $students = Student::with('courses', 'major')->findOrFail($id);
        
        return view('pages.studentdetail', compact('students'));
    }

    
    public function indexMajors(){
        $majors = Major::with('students')->paginate(10);
        
        return view('pages.allmajors', compact('majors'));
    }
    
    public function showMajors(string $majornya)
    {
        $students = Student::whereRelation('major', 'major_name', $majornya)->paginate(10);

        return view('pages.majorpage', compact('students', 'majornya'));
    }

    public function search(Request $request) {
        $search = $request->input('q');

        $students = Student::where('students_name', 'like', "%$search%")->paginate(1000);
        
        return view('pages.home', compact('students'));
    }
}
