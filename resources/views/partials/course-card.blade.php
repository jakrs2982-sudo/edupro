@php
    $tones = ['tone-ink', 'tone-teal', 'tone-orange', 'tone-green', 'tone-slate'];
    $icons = ['bi-code-slash', 'bi-cup-hot-fill', 'bi-filetype-html', 'bi-file-earmark-spreadsheet-fill', 'bi-laptop'];
    $tone = $tones[$c->id % count($tones)];
    $icon = $icons[$c->id % count($icons)];
@endphp
<a href="{{ route('courses.show', $c) }}" class="course-card h-100">
    <div class="course-tile {{ $tone }}">
        <i class="bi {{ $icon }}"></i>
        <span class="badge-best">{{ $c->price > 0 ? '৳' . number_format($c->price) : __('student.free') }}</span>
    </div>
    <div class="course-body">
        <h3>{{ $c->title }}</h3>
        <p>{{ $c->category?->name ?? __('admin.level_' . $c->level) }}</p>
        <div class="course-meta">
            <span><i class="bi bi-play-circle"></i> {{ $c->lessons_count }} {{ __('site.lessons') }}</span>
            <span><i class="bi bi-people"></i> {{ $c->students_count }} {{ __('site.students') }}</span>
        </div>
    </div>
</a>
