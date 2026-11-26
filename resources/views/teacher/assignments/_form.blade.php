@if ($courses->isEmpty())
    <div class="alert alert-warning mb-0">{{ __('teacher.need_course') }}
        <a href="{{ route('teacher.courses.create') }}">{{ __('teacher.new_course') }}</a></div>
@else
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">{{ __('teacher.course') }}</label>
        <select name="course_id" class="form-select @error('course_id') is-invalid @enderror">
            <option value="">{{ __('teacher.select_course') }}</option>
            @foreach ($courses as $c)
                <option value="{{ $c->id }}" @selected((string) old('course_id', $assignment->course_id ?? request('course')) === (string) $c->id)>{{ $c->title }}</option>
            @endforeach
        </select>
        @error('course_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('teacher.assignment_title') }}</label>
        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $assignment->title ?? '') }}">
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label">{{ __('teacher.instructions') }}</label>
        <textarea name="description" rows="4" class="form-control">{{ old('description', $assignment->description ?? '') }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('teacher.due_at') }}</label>
        <input type="datetime-local" name="due_at" class="form-control @error('due_at') is-invalid @enderror"
               value="{{ old('due_at', isset($assignment) && $assignment->due_at ? $assignment->due_at->format('Y-m-d\TH:i') : '') }}">
        @error('due_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('teacher.max_marks') }}</label>
        <input type="number" min="1" name="max_marks" class="form-control @error('max_marks') is-invalid @enderror" value="{{ old('max_marks', $assignment->max_marks ?? 100) }}">
        @error('max_marks')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
<div class="d-flex gap-2 mt-4">
    <button class="btn btn-primary">{{ __('admin.save') }}</button>
    <a href="{{ route('teacher.assignments.index') }}" class="btn btn-ghost">{{ __('admin.cancel') }}</a>
</div>
@endif
