<footer class="footer-pub">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-4">
                <a class="logo text-white mb-2" href="{{ route('home') }}"><i class="bi bi-mortarboard-fill"></i> EduPro</a>
                <p class="mb-0">{{ __('messages.tagline') }}</p>
            </div>
            <div class="col-6 col-lg-2">
                <h6>{{ __('site.quick_links') }}</h6>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}">{{ __('messages.home') }}</a></li>
                    <li><a href="{{ route('courses') }}">{{ __('messages.courses') }}</a></li>
                    <li><a href="{{ route('about') }}">{{ __('messages.about') }}</a></li>
                    <li><a href="{{ route('contact') }}">{{ __('messages.contact') }}</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6>{{ __('site.top_courses') }}</h6>
                <ul class="list-unstyled">
                    @foreach (['java', 'laravel', 'web', 'excel'] as $k)
                        <li><a href="{{ route('courses') }}">{{ __('site.course.' . $k . '.t') }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6>{{ __('site.support') }}</h6>
                <ul class="list-unstyled">
                    <li><a href="{{ route('contact') }}">{{ __('site.faq') }}</a></li>
                    <li><a href="{{ route('contact') }}">{{ __('site.help_center') }}</a></li>
                    <li><a href="#">{{ __('site.terms') }}</a></li>
                    <li><a href="#">{{ __('site.privacy') }}</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6>{{ __('site.contact_us') }}</h6>
                <ul class="list-unstyled">
                    <li><i class="bi bi-envelope"></i> support@edupro.com</li>
                    <li><i class="bi bi-telephone"></i> +880 1234 567890</li>
                    <li><i class="bi bi-geo-alt"></i> {{ __('site.address') }}</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container py-3">© {{ date('Y') }} EduPro. {{ __('site.rights') }}</div>
    </div>
</footer>
