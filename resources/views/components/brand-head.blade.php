{{-- ロゴの文字用フォント。text= で「超乱闘」の3文字だけ取るので数KBで済む --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Dela+Gothic+One&text={{ rawurlencode(config('app.name')) }}&display=swap">
<link rel="icon" href="/icons/logo.svg" type="image/svg+xml">
<style>
    .brand-wordmark {
        font-family: 'Dela Gothic One', 'Hiragino Kaku Gothic StdN', sans-serif;
        font-weight: 900;
        display: inline-block;
        transform: skewX(-10deg);
        letter-spacing: .02em;
        background: linear-gradient(180deg, #fef08a 0%, #facc15 45%, #f97316 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        filter: drop-shadow(2px 2px 0 #7f1d1d);
    }
</style>
