<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::with([
            'entries' => fn ($query) => $query->whereBelongsTo($request->user()),
        ])
            ->orderBy('day')
            ->orderBy('period')
            ->orderBy('code')
            ->get();

        return view('courses.index', [
            'courses' => $courses,
        ]);
    }
}
