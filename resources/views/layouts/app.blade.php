<!DOCTYPE html>
<html lang="ja" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@hasSection('title')@yield('title') | @endif{{ config('app.name') }}</title>
    <x-brand-head />
    <script src="https://cdn.tailwindcss.com?plugins=typography"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3/dist/cdn.min.js"></script>
    <style>[x-cloak]{display:none}</style>

    {{-- PWA: ホーム画面に追加するとアプリのように開き、Web Pushで通知を受け取れる --}}
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#0f172a">
    <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="{{ config('app.name') }}">
</head>
<body class="h-full bg-slate-100 text-slate-800">
<div class="min-h-full">
    <nav class="bg-slate-900 text-slate-100">
        <div class="mx-auto max-w-6xl px-4">
            <div class="flex min-h-14 flex-wrap items-center justify-between gap-2 py-2">
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                    <a href="{{ route('dashboard') }}" aria-label="{{ config('app.name') }} ホーム">
                        <x-logo />
                    </a>
                    @php
                        $menu = [
                            'ゲーム' => ['🎮', [
                                'tournaments.index' => ['🏆', 'トーナメント'],
                                'tierlists.index'   => ['📊', 'Tierリスト'],
                                'games.index'       => ['🎮', 'ゲーム時間'],
                                'steam.index'       => ['🕹️', 'Steam'],
                                'matches.index'     => ['⚔️', '戦績'],
                                'social.index'      => ['📋', 'ソシャゲ日課'],
                                'pokemon.index'     => ['🔴', 'ポケモン計算'],
                                'arcade.index'      => ['👾', 'ミニゲーム'],
                                'monsters.index'    => ['🐣', 'モンスター'],
                            ]],
                            'からだ' => ['💪', [
                                'sleep.index'   => ['😴', '睡眠'],
                                'fitness.index' => ['💪', 'フィットネス'],
                            ]],
                            'おかね' => ['💰', [
                                'expenses.index' => ['💰', '家計簿'],
                            ]],
                            'ツール' => ['🧰', [
                                'tools.index'   => ['🧰', 'ツール一覧'],
                                'tools.image'   => ['🖼️', '画像変換'],
                                'tools.text'    => ['🔤', '文字変換'],
                                'tools.qr'      => ['🔳', 'QRコード作成'],
                                'tools.ogp'     => ['🔍', 'OGP確認'],
                                'tools.ssl'     => ['🔒', 'SSLチェッカー'],
                                'tools.ip'      => ['📡', 'IPアドレス確認'],
                                'tools.capture' => ['📸', 'ページ→PDF/画像'],
                                'tools.base64'  => ['🧩', 'Base64→画像'],
                                'tools.lottery' => ['🎲', 'くじ引き・抽選'],
                            ]],
                            'みんな' => ['👥', [
                                'tasks.index'     => ['✅', 'タスク'],
                                'diaries.index'   => ['📔', '日記'],
                                'surveys.index'   => ['🗳️', 'アンケート'],
                                'schedule.index'  => ['📅', '予定'],
                                'documents.index' => ['📚', '資料'],
                                'memos.index'     => ['📝', 'メモ'],
                                'whiteboards.index' => ['🖊️', 'ホワイトボード'],
                                'links.index'     => ['🔗', 'リンク集'],
                            ]],
                        ];
                    @endphp
                    <div class="flex flex-wrap items-center gap-1 text-sm">
                        @foreach ($menu as $cat => [$catIcon, $items])
                            @php $catActive = collect($items)->keys()->contains(fn ($r) => request()->routeIs(Str::before($r, '.').'*')); @endphp
                            <div x-data="{open:false}" @click.away="open=false" class="relative">
                                <button @click="open=!open"
                                        class="rounded px-3 py-1.5 hover:bg-slate-700 {{ $catActive ? 'bg-slate-700' : '' }}">
                                    {{ $catIcon }} {{ $cat }} <span class="text-[10px]">▼</span>
                                </button>
                                <div x-show="open" x-cloak @click="open=false"
                                     class="absolute left-0 z-50 mt-1 w-52 overflow-hidden rounded-lg bg-white py-1 text-slate-800 shadow-xl ring-1 ring-black/5">
                                    @foreach ($items as $route => [$icon, $label])
                                        <a href="{{ route($route) }}"
                                           class="block px-4 py-2 hover:bg-slate-100 {{ request()->routeIs(Str::before($route, '.').'*') ? 'bg-slate-100 font-semibold' : '' }}">
                                            {{ $icon }} {{ $label }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                        @if (auth()->user()?->is_admin)
                            <a href="{{ route('admin.index') }}"
                               class="rounded px-3 py-1.5 text-amber-300 hover:bg-slate-700 {{ request()->routeIs('admin.*') ? 'bg-slate-700' : '' }}">
                                🛠️ 管理
                            </a>
                        @endif
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 text-sm hover:opacity-80">
                            <x-avatar :user="auth()->user()" :size="28" />
                            <span class="hidden sm:inline">{{ auth()->user()->name }}</span>
                            <span class="rounded-full bg-amber-400 px-2 py-0.5 text-xs font-bold text-slate-900">
                                {{ number_format(auth()->user()->points) }}pt
                            </span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="rounded bg-slate-700 px-3 py-1.5 text-sm hover:bg-slate-600">ログアウト</button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-6xl px-4 py-6">
        @if (session('status'))
            <div x-data="{show:true}" x-show="show" x-init="setTimeout(() => show = false, 5000)" x-transition
                 class="mb-4 flex items-start justify-between gap-3 rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-sm">
                <span>✅ {{ session('status') }}</span>
                <button @click="show=false" class="shrink-0 text-emerald-500 hover:text-emerald-800">✕</button>
            </div>
        @endif
        @if ($errors->any())
            <div x-data="{show:true}" x-show="show" x-transition
                 class="mb-4 flex items-start justify-between gap-3 rounded-xl border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-sm">
                <div>
                    <p class="mb-1 font-semibold">⚠️ 入力を確認してください</p>
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button @click="show=false" class="shrink-0 text-rose-400 hover:text-rose-700">✕</button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="mx-auto max-w-6xl px-4 py-8 text-center text-xs text-slate-400">
        {{ config('app.name') }} — 身内専用ポータル
    </footer>
</div>
<x-birthday-party />
<script>
    // Service Worker を登録（通知の受け口とオフライン案内。失敗しても本体は普通に動く）
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(() => {});
        });
    }
</script>
</body>
</html>
