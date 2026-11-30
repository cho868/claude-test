@props(['size' => 'sm'])
{{--
    超乱闘のロゴ。
    - sm     : ナビ用。アイコン（ロゴ画像から切り抜いた「超」）＋ 筆文字の「超乱闘」
    - hero   : ロゴ画像そのまま（16:9。ログイン画面）
    - banner : 横長バナー（3:1。ダッシュボード上部）
    画像は public/images/brand/。小さい画面では小さい版を読む（srcset）。
--}}
@if ($size === 'hero')
    <img src="/images/brand/logo-1280.webp"
         srcset="/images/brand/logo-640.webp 640w, /images/brand/logo-1280.webp 1280w"
         sizes="(max-width: 640px) 100vw, 640px"
         width="1280" height="720" alt="{{ config('app.name') }} CHORANTO"
         {{ $attributes->merge(['class' => 'h-auto w-full']) }}>
@elseif ($size === 'banner')
    <img src="/images/brand/banner-1200.webp"
         srcset="/images/brand/banner-600.webp 600w, /images/brand/banner-1200.webp 1200w"
         sizes="(max-width: 640px) 100vw, 1200px"
         width="1200" height="400" alt="{{ config('app.name') }} CHORANTO"
         {{ $attributes->merge(['class' => 'h-auto w-full']) }}>
@else
    <span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2']) }}>
        <img src="/icons/icon-192.png" width="32" height="32" alt="" class="h-8 w-8 shrink-0">
        <span class="brand-wordmark text-2xl leading-none">{{ config('app.name') }}</span>
    </span>
@endif
