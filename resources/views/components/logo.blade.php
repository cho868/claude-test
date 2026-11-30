@props(['size' => 'sm'])
@php
    // 超乱闘のロゴ。マーク（衝撃バースト＋稲妻）はSVG直書き、文字は Dela Gothic One（3文字だけサブセット読み込み）
    $lg = $size === 'lg';
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center '.($lg ? 'gap-3' : 'gap-2')]) }}>
    <svg viewBox="0 0 100 100" width="{{ $lg ? 64 : 32 }}" height="{{ $lg ? 64 : 32 }}" class="{{ $lg ? 'h-16 w-16' : 'h-8 w-8' }} shrink-0 drop-shadow" aria-hidden="true">
        <defs>
            <linearGradient id="logo-burst-{{ $size }}" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#fb923c"/><stop offset="1" stop-color="#dc2626"/>
            </linearGradient>
        </defs>
        <polygon fill="url(#logo-burst-{{ $size }})" stroke="#0f172a" stroke-width="3" stroke-linejoin="round" points="43.6,4.4 53.7,20.2 66.1,10.1 69.9,23.6 87.0,21.1 76.7,38.7 91.6,44.2 81.8,53.9 92.7,67.2 74.8,68.7 77.1,84.7 61.7,77.6 56.5,96.5 46.0,82.8 33.9,89.9 32.5,73.2 13.8,78.3 21.5,62.1 8.4,55.8 18.2,46.1 6.4,32.4 26.0,31.9 22.9,15.3 37.9,21.5"/>
        <polygon fill="#fde047" stroke="#0f172a" stroke-width="3.5" stroke-linejoin="round" points="58,16 31,55 47,55 40,86 70,43 54,43 63,16"/>
    </svg>
    <span class="inline-flex flex-col leading-none">
        <span class="brand-wordmark {{ $lg ? 'text-5xl' : 'text-2xl' }}">{{ config('app.name') }}</span>
        @if ($lg)
            <span class="mt-1 pl-1 text-[0.65rem] font-bold tracking-[0.5em] text-slate-400">CHO-RANTO</span>
        @endif
    </span>
</span>
