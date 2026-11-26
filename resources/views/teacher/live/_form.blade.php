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
                <option value="{{ $c->id }}" @selected((string) old('course_id', $liveClass->course_id ?? request('course')) === (string) $c->id)>{{ $c->title }}</option>
            @endforeach
        </select>
        @error('course_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('teacher.class_title') }}</label>
        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $liveClass->title ?? '') }}">
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('teacher.starts_at') }}</label>
        <input type="datetime-local" name="starts_at" class="form-control @error('starts_at') is-invalid @enderror"
               value="{{ old('starts_at', isset($liveClass) ? $liveClass->starts_at->format('Y-m-d\TH:i') : '') }}">
        @error('starts_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('teacher.duration') }}</label>
        <input type="number" min="5" max="600" name="duration_minutes" class="form-control @error('duration_minutes') is-invalid @enderror" value="{{ old('duration_minutes', $liveClass->duration_minutes ?? 60) }}">
        @error('duration_minutes')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label">{{ __('teacher.meeting_link') }}</label>
        <input type="text" name="link" class="form-control @error('link') is-invalid @enderror" placeholder="https://" value="{{ old('link', $liveClass->link ?? '') }}">
        <div class="form-text">{{ __('teacher.meeting_hint') }}</div>
        @error('link')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
<div class="d-flex gap-2 mt-4">
    <button class="btn btn-primary">{{ __('admin.save') }}</button>
    <a href="{{ route('teacher.live.index') }}" class="btn btn-ghost">{{ __('admin.cancel') }}</a>
</div>
@endif
