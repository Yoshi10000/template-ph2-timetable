<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\TimetableEntry;
use Illuminate\Http\Request;

class TimetableEntryController extends Controller
{
    public function index(Request $request)
    {
        $entries = $request->user()->entries()->with('course')
            ->join('courses', 'timetable_entries.course_id', '=', 'courses.id')
            ->select('timetable_entries.*')
            ->orderBy('courses.day')
            ->orderBy('courses.period')
            ->orderBy('courses.code')
            ->get();

        return view('entries.index', [
            'entries' => $entries,
        ]);
    }

    public function create()
    {
        $courses = Course::orderBy('day')
            ->orderBy('period')
            ->orderBy('code')
            ->get();

        return view('entries.create', [
            'courses' => $courses,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => ['required', 'integer', 'exists:courses,id'],
        ], [
            'course_id.required' => '授業を一覧から選んでください',
            'course_id.integer' => '授業を一覧から選んでください',
            'course_id.exists' => '授業を一覧から選んでください',
        ]);

        $course = Course::findOrFail($validated['course_id']);
        $hasConflict = $request->user()->entries()->whereHas('course', function ($query) use ($course) {
            $query->where('day', $course->day)
                ->where('period', $course->period);
        })->exists();

        if ($hasConflict) {
            return back()
                ->withErrors(['course_id' => 'その曜日・時限にはすでに授業が登録されています'])
                ->withInput();
        }

        $request->user()->entries()->create($validated);

        return redirect()->route('entries.index');
    }

    public function destroy(TimetableEntry $entry)
    {
        $entry->delete();

        return redirect()->route('entries.index');
    }
}
