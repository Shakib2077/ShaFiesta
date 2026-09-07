@php $currentLocale = request()->cookie('sf_locale', 'en') === 'bn' ? 'bn' : 'en'; @endphp

<button type="button" class="icon-btn" data-theme-toggle aria-label="Toggle dark mode" title="Toggle dark mode">
    <i class="bi bi-moon-stars"></i>
    <i class="bi bi-sun-fill"></i>
</button>

<div class="dropdown">
    <button class="icon-btn dropdown-toggle" data-bs-toggle="dropdown" aria-label="Language" title="Language">
        <i class="bi bi-translate"></i>
    </button>
    <div class="dropdown-menu dropdown-menu-end" style="min-width:170px">
        <h6 class="dropdown-header"><i class="bi bi-globe2 me-1"></i>Language / ভাষা</h6>
        <a class="dropdown-item d-flex align-items-center justify-content-between" href="{{ route('locale.switch', ['lang' => 'en']) }}">
            <span><i class="bi bi-circle-fill me-2" style="color:#1d4ed8;font-size:.55rem"></i>English</span>
            @if($currentLocale === 'en')<i class="bi bi-check-lg text-success"></i>@endif
        </a>
        <a class="dropdown-item d-flex align-items-center justify-content-between" href="{{ route('locale.switch', ['lang' => 'bn']) }}">
            <span><i class="bi bi-circle-fill me-2" style="color:#15803d;font-size:.55rem"></i>বাংলা</span>
            @if($currentLocale === 'bn')<i class="bi bi-check-lg text-success"></i>@endif
        </a>
    </div>
</div>
