<div>
    <label class="form-label">{{ __('teacher.lesson_title') }}</label>
    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $lesson->title ?? '') }}">
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div>
    <label class="form-label">{{ __('teacher.video_url') }}</label>
    <input type="text" name="video_url" class="form-control @error('video_url') is-invalid @enderror" placeholder="https://" value="{{ old('video_url', $lesson->video_url ?? '') }}">
    @error('video_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div>
    <label class="form-label">{{ __('teacher.lesson_notes') }}</label>
    <textarea name="content" rows="3" class="form-control">{{ old('content', $lesson->content ?? '') }}</textarea>
</div>
<div>
    <label class="form-label">{{ __('teacher.position') }}</label>
    <input type="number" min="1" name="position" class="form-control" value="{{ old('position', $lesson->position ?? '') }}">
</div>
