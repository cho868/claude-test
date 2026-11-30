<?php
/**
 * PWA用アイコンを生成する（public/icons/）。
 * 画像ファイルを外から持ち込まずに済むよう、GDで描いて書き出す。
 *
 *   php scripts/make-icons.php
 */
const BG = [15, 23, 42];      // slate-900（縁取りにも使う）
const BURST_A = [251, 146, 60]; // orange-400
const BURST_B = [220, 38, 38];  // red-600
const BOLT = [253, 224, 71];    // yellow-300

// ロゴのマーク（resources/views/components/logo.blade.php / public/icons/logo.svg と同じ座標。100x100基準）
const BURST = [43.6,4.4, 53.7,20.2, 66.1,10.1, 69.9,23.6, 87.0,21.1, 76.7,38.7, 91.6,44.2, 81.8,53.9,
    92.7,67.2, 74.8,68.7, 77.1,84.7, 61.7,77.6, 56.5,96.5, 46.0,82.8, 33.9,89.9, 32.5,73.2,
    13.8,78.3, 21.5,62.1, 8.4,55.8, 18.2,46.1, 6.4,32.4, 26.0,31.9, 22.9,15.3, 37.9,21.5];
const BOLT_PTS = [58,16, 31,55, 47,55, 40,86, 70,43, 54,43, 63,16];

/** 100x100基準の座標を、余白つきのキャンバス座標へ */
function place(array $pts, float $pad, float $w): array
{
    return array_map(fn ($v) => (int) round($pad + $v / 100 * $w), $pts);
}

/** 縁取り: 同じ形を周囲16方向にずらして塗る（GDの太線は角が欠けるため） */
function outline(\GdImage $im, array $pts, float $r, int $color): void
{
    for ($i = 0; $i < 16; $i++) {
        $dx = (int) round(cos($i * M_PI / 8) * $r);
        $dy = (int) round(sin($i * M_PI / 8) * $r);
        $moved = [];
        foreach ($pts as $k => $v) {
            $moved[] = $v + ($k % 2 === 0 ? $dx : $dy);
        }
        imagefilledpolygon($im, $moved, $color);
    }
}

/** 4倍で描いて縮小することで、GDでもエッジを滑らかにする */
function draw(int $size, bool $rounded, float $inset): \GdImage
{
    $s = $size * 4;
    $im = imagecreatetruecolor($s, $s);
    imagealphablending($im, false);
    imagesavealpha($im, true);
    imagefilledrectangle($im, 0, 0, $s, $s, imagecolorallocatealpha($im, 0, 0, 0, 127));
    imagealphablending($im, true);

    $bg = imagecolorallocate($im, ...BG);

    if ($rounded) {
        $r = (int) ($s * 0.22);
        imagefilledrectangle($im, $r, 0, $s - $r, $s, $bg);
        imagefilledrectangle($im, 0, $r, $s, $s - $r, $bg);
        foreach ([[$r, $r], [$s - $r, $r], [$r, $s - $r], [$s - $r, $s - $r]] as [$cx, $cy]) {
            imagefilledellipse($im, $cx, $cy, $r * 2, $r * 2, $bg);
        }
    } else {
        imagefilledrectangle($im, 0, 0, $s, $s, $bg);
    }

    $pad = $s * $inset;
    $w = $s - $pad * 2;

    // バースト: 左上→右下のグラデーション。マスク画像に形を描き、色を行ごとに塗る
    $mask = imagecreatetruecolor($s, $s);
    imagefilledrectangle($mask, 0, 0, $s, $s, imagecolorallocate($mask, 0, 0, 0));
    outline($im, place(BURST, $pad, $w), $w * 0.02, $bg);
    imagefilledpolygon($mask, place(BURST, $pad, $w), imagecolorallocate($mask, 255, 255, 255));
    for ($y = 0; $y < $s; $y++) {
        for ($x = 0; $x < $s; $x++) {
            if ((imagecolorat($mask, $x, $y) & 0xFF) === 0) {
                continue;
            }
            $t = min(1, max(0, (($x - $pad) + ($y - $pad)) / ($w * 2)));
            $c = [];
            foreach ([0, 1, 2] as $k) {
                $c[] = (int) (BURST_A[$k] + (BURST_B[$k] - BURST_A[$k]) * $t);
            }
            imagesetpixel($im, $x, $y, ($c[0] << 16) | ($c[1] << 8) | $c[2]);
        }
    }
    imagedestroy($mask);

    // 稲妻（背景色の縁取り → 黄色）
    outline($im, place(BOLT_PTS, $pad, $w), $w * 0.03, $bg);
    imagefilledpolygon($im, place(BOLT_PTS, $pad, $w), imagecolorallocate($im, ...BOLT));

    $out = imagescale($im, $size, $size, IMG_BICUBIC);
    imagesavealpha($out, true);
    imagedestroy($im);

    return $out;
}

$dir = __DIR__.'/../public/icons';
@mkdir($dir, 0755, true);

$files = [
    // [ファイル名, サイズ, 角丸, 余白(マスク対応は内側80%に収める)]
    ['icon-192.png', 192, true, 0.12],
    ['icon-512.png', 512, true, 0.12],
    ['icon-maskable-512.png', 512, false, 0.18],
    ['apple-touch-icon.png', 180, false, 0.12],
];

foreach ($files as [$name, $size, $rounded, $inset]) {
    $im = draw($size, $rounded, $inset);
    imagepng($im, "{$dir}/{$name}", 9);
    imagedestroy($im);
    echo "generated: {$name} ({$size}px)\n";
}
