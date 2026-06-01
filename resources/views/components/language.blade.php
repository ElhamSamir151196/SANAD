<style>
.lang-switcher .lang-btn {
    font-size: .8rem;
    text-decoration: none;
    color: #6c757d;
    padding: 3px 9px;
    border-radius: 12px;
    border: 1px solid transparent;
    transition: all .2s;
}

.lang-switcher .lang-btn:hover {
    background: #f0f0f0;
    color: #333;
}

.lang-switcher .lang-btn.active {
    background: #e8f0fe;
    color: #1a6b4a;
    border-color: #1a6b4a;
    font-weight: 600;
}

.flag-icon{
    width:20px;
    height:20px;
    object-fit:cover;
    border-radius:50%;
}

.dropdown-toggle{
    border-radius:10px !important;
}
</style>

@php
$locale = app()->getLocale();

$langs = [
    'ar' => [
        'flag' => asset('images/flags/sa.png'),
        'label' => 'العربية'
    ],
    'en' => [
        'flag' => asset('images/flags/gb.png'),
        'label' => 'English'
    ],
];
@endphp

<div class="dropdown">
    <button
        class="btn btn-sm btn-outline-secondary dropdown-toggle d-flex align-items-center gap-2"
        type="button"
        data-bs-toggle="dropdown"
    >
        <img
            src="{{ $langs[$locale]['flag'] }}"
            class="flag-icon"
        >
        {{ $langs[$locale]['label'] }}
    </button>

    <ul class="dropdown-menu">
        @foreach ($langs as $code => $info)
            <li>
                <a
                    class="dropdown-item d-flex align-items-center gap-2 {{ $locale === $code ? 'active' : '' }}"
                    href="{{ route('lang.switch', $code) }}"
                >
                    <img
                        src="{{ $info['flag'] }}"
                        class="flag-icon"
                    >
                    {{ $info['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
</div>