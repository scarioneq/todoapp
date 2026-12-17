@php($markSize = $markSize ?? 'w-9 h-9')

<span class="inline-flex items-center gap-2.5 select-none">
    <svg viewBox="0 0 44 44" fill="none" class="{{ $markSize }} shrink-0" aria-hidden="true">
        <rect x="4.5" y="7" width="35" height="35" rx="12" fill="var(--c-accent)" transform="rotate(-6 22 24)"/>
        <path d="M13 25.8c2.5 2.1 4.8 4.7 6.9 7.7 3.6-7.8 8-14.3 13.3-19.6"
              stroke="#fff" stroke-width="4.4" stroke-linecap="round"/>
        <path d="M37.6 5.4l2.1-1.7M41.2 10.6l2.4-.5"
              stroke="var(--c-accent)" stroke-width="2.2" stroke-linecap="round"/>
    </svg>

    <span class="font-logo leading-none {{ $wordClass ?? 'text-2xl' }}">TodoApp</span>
</span>
