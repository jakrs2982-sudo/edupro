@php
    $role = auth()->user()->role;
    $pendingPayments = $role === 'admin' ? \App\Models\Payment::where('status', 'pending')->count() : 0;
    // [আইকন, নামের চাবি, রুটের নাম, কোন রুটে "সক্রিয়" দেখাবে, ব্যাজ সংখ্যা]
    $menus = [
        'admin' => [
            ['bi-grid-1x2-fill', 'dashboard', 'admin.dashboard', 'admin.dashboard'],
            ['bi-people-fill', 'menu_users', 'admin.users.index', 'admin.users.*'],
            ['bi-journal-bookmark-fill', 'menu_courses', 'admin.courses.index', 'admin.courses.*'],
            ['bi-tags-fill', 'menu_categories', 'admin.categories.index', 'admin.categories.*'],
            ['bi-cash-coin', 'pay.menu_admin', 'admin.payments.index', 'admin.payments.*', $pendingPayments],
            ['bi-bar-chart-fill', 'menu_reports', 'admin.reports', 'admin.reports'],
            ['bi-gear-fill', 'pay.menu_settings', 'admin.settings', 'admin.settings*'],
        ],
        'teacher' => [
            ['bi-grid-1x2-fill', 'dashboard', 'teacher.dashboard', 'teacher.dashboard'],
            ['bi-journal-bookmark-fill', 'menu_my_courses', 'teacher.courses.index', 'teacher.courses.*'],
            ['bi-broadcast', 'menu_live', 'teacher.live.index', 'teacher.live.*'],
            ['bi-clipboard-check-fill', 'menu_assignments', 'teacher.assignments.index', 'teacher.assignments.*'],
            ['bi-patch-question-fill', 'menu_quizzes', 'teacher.quizzes.index', 'teacher.quizzes.*'],
            ['bi-people-fill', 'menu_students', 'teacher.students', 'teacher.students'],
        ],
        'student' => [
            ['bi-grid-1x2-fill', 'dashboard', 'student.dashboard', 'student.dashboard'],
            ['bi-journal-bookmark-fill', 'menu_my_courses', 'student.courses.index', 'student.courses.*'],
            ['bi-broadcast', 'menu_live', 'student.live', 'student.live'],
            ['bi-clipboard-check-fill', 'menu_assignments', 'student.assignments.index', 'student.assignments.*'],
            ['bi-patch-question-fill', 'menu_quizzes', 'student.quizzes.index', 'student.quizzes.*'],
            ['bi-award-fill', 'menu_certificates', 'student.certificates.index', 'student.certificates.*'],
            ['bi-wallet2', 'pay.menu_student', 'student.payments', 'student.payments'],
        ],
    ];
@endphp
<aside class="sidebar">
    <a href="{{ route('home') }}" class="logo"><i class="bi bi-mortarboard-fill"></i> EduPro</a>
    <nav>
        @foreach ($menus[$role] as $item)
            @php
                [$icon, $key, $routeName, $pattern] = $item;
                $badge = $item[4] ?? 0;
            @endphp
            <a href="{{ route($routeName) }}" class="{{ request()->routeIs($pattern) ? 'active' : '' }}">
                <i class="bi {{ $icon }}"></i>
                {{ __(str_contains($key, '.') ? $key : 'messages.' . $key) }}
                @if ($badge > 0)<span class="menu-badge">{{ $badge }}</span>@endif
            </a>
        @endforeach
    </nav>
    <form method="POST" action="{{ route('logout') }}" class="logout">
        @csrf
        <button><i class="bi bi-box-arrow-left"></i> {{ __('messages.logout') }}</button>
    </form>
</aside>
