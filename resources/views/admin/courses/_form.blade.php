<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">{{ __('admin.title_en') }}</label>
        <input type="text" name="title_en" class="form-control @error('title_en') is-invalid @enderror" value="{{ old('title_en', $course->title_en ?? '') }}">
        @error('title_en')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('admin.title_bn') }}</label>
        <input type="text" name="title_bn" class="form-control" value="{{ old('title_bn', $course->title_bn ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('admin.category') }}</label>
        <select name="category_id" class="form-select">
            <option value="">{{ __('admin.no_category') }}</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected((string) old('category_id', $course->category_id ?? '') === (string) $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('admin.teacher') }}</label>
        <select name="teacher_id" class="form-select">
            <option value="">{{ __('admin.no_teacher') }}</option>
            @foreach ($teachers as $t)
                <option value="{{ $t->id }}" @selected((string) old('teacher_id', $course->teacher_id ?? '') === (string) $t->id)>{{ $t->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">{{ __('admin.level') }}</label>
        <select name="level" class="form-select">
            @foreach (['beginner', 'intermediate', 'advanced'] as $l)
                <option value="{{ $l }}" @selected(old('level', $course->level ?? 'beginner') === $l)>{{ __('admin.level_' . $l) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">{{ __('admin.price') }}</label>
        <input type="number" step="0.01" min="0" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $course->price ?? 0) }}">
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">{{ __('admin.status') }}</label>
        <select name="status" class="form-select">
            @foreach (['draft', 'published'] as $s)
                <option value="{{ $s }}" @selected(old('status', $course->status ?? 'draft') === $s)>{{ __('admin.status_' . $s) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">{{ __('admin.description') }}</label>
        <textarea name="description" rows="4" class="form-control">{{ old('description', $course->description ?? '') }}</textarea>
    </div>
</div>
<div class="d-flex gap-2 mt-4">
    <button class="btn btn-primary">{{ __('admin.save') }}</button>
    <a href="{{ route('admin.courses.index') }}" class="btn btn-ghost">{{ __('admin.cancel') }}</a>
</div>
