@props(['href' => route('login')])

<a class="brand-mark" href="{{ $href }}" aria-label="SENDEN">
    <span class="brand-mark__icon" aria-hidden="true">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
            <path d="M4.5 7.5 12 3.8l7.5 3.7v9L12 20.2l-7.5-3.7v-9Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
            <path d="m4.8 7.7 7.2 3.7 7.2-3.7M12 11.5v8.2M8.2 5.7l7.4 3.8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </span>
    <span>SENDEN</span>
</a>
