<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        // Ambil data terbaru, 6 per halaman agar rapi
        $courses = Course::latest()->paginate(6);
        
        return view('courses.index', compact('courses'));
    }

    // Tambahkan ini di dalam class CourseController
    public function search(Request $request)
    {
        $query = $request->input('q');

        // Cari berdasarkan nama atau kode mata kuliah
        $courses = Course::where('name', 'like', "%{$query}%")
                        ->orWhere('course_code', 'like', "%{$query}%")
                        ->orWhere('lecturer', 'like', "%{$query}%") // Bonus: cari dosen juga
                        ->get();

        // Kembalikan dalam format JSON
        return response()->json($courses);
    }
}