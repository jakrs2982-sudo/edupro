<?php

namespace App\Http\Controllers\Teacher;

use App\Models\LiveClass;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LiveClassController extends TeacherController
{
    private function rules(): array
    {
        return [
            'course_id' => $this->courseRule(),
            'title' => ['required', 'max:150'],
            'starts_at' => ['required', 'date'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:600'],
            'link' => ['nullable', 'url', 'max:255'],
        ];
    }

    public function index()
    {
        $ids = $this->myCourses()->pluck('id');
        $classes = LiveClass::with('course')->whereIn('course_id', $ids)->orderByDesc('starts_at')->paginate(10);

        return view('teacher.live.index', compact('classes'));
    }

    public function create()
    {
        return view('teacher.live.create', ['courses' => $this->myCourses()->orderBy('title_en')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->msgs());
        $data['room'] = 'edupro-' . Str::lower(Str::random(10));

        LiveClass::create($data);

        return redirect()->route('teacher.live.index')->with('ok', __('admin.saved'));
    }

    public function edit(LiveClass $liveClass)
    {
        $this->ownCourse($liveClass->course);

        return view('teacher.live.edit', [
            'liveClass' => $liveClass,
            'courses' => $this->myCourses()->orderBy('title_en')->get(),
        ]);
    }

    public function update(Request $request, LiveClass $liveClass)
    {
        $this->ownCourse($liveClass->course);
        $liveClass->update($request->validate($this->rules(), $this->msgs()));

        return redirect()->route('teacher.live.index')->with('ok', __('admin.saved'));
    }

    public function destroy(LiveClass $liveClass)
    {
        $this->ownCourse($liveClass->course);
        $liveClass->delete();

        return back()->with('ok', __('admin.deleted'));
    }
}
