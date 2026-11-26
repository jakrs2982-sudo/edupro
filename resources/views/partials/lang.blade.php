<div class="lang">
    <a href="{{ route('lang.switch', 'bn') }}" class="{{ app()->getLocale() === 'bn' ? 'on' : '' }}">বাংলা</a>
    <a href="{{ route('lang.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'on' : '' }}">EN</a>
</div>
