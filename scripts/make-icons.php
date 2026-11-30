<?php
/**
 * PWA用アイコンを生成する（public/icons/）。
 * ロゴ画像（public/images/brand/logo-1280.webp）から「超」の赤い文字だけを切り抜き、
 * 和紙色の地に置き直して書き出す。フォントを使わないのでサーバーに日本語フォントは要らない。
 *
 *   php scripts/make-icons.php
 */
const SRC = __DIR__.'/../public/images/brand/logo-1280.webp';
const GLYPH_BOX = [215, 45, 497, 312];  // ロゴ画像の中で「超」がある範囲（x1, y1, x2, y2）
const PAPER = [243, 234, 214];          // 和紙色（ロゴの地の色に合わせる）
const INK = [178, 42, 32];              // 朱色（ロゴの文字色）

/** 元画像から「超」の形を 0〜1 の濃さの配列で取り出す（赤みの強さ＝濃さ） */
function extractGlyph(): array
{
    $src = imagecreatefromwebp(SRC) ?: throw new RuntimeException('ロゴ画像が読めません: '.SRC);
    [$x1, $y1, $x2, $y2] = GLYPH_BOX;
    $alpha = [];
    for ($y = $y1; $y < $y2; $y++) {
        for ($x = $x1; $x < $x2; $x++) {
            $c = imagecolorat($src, $x, $y);
            $r = ($c >> 16) & 0xFF;
            $g = ($c >> 8) & 0xFF;
            $b = $c & 0xFF;
            $redness = $r - ($g + $b) / 2;       // 和紙は 20 前後、朱は 140 前後
            $alpha[$y - $y1][$x - $x1] = min(1, max(0, ($redness - 45) / 70));
        }
    }
    imagedestroy($src);

    return $alpha;
}

/** 和紙色の地に「超」を置く。$scale は文字の大きさ（アイコンの一辺に対する割合） */
function draw(array $glyph, int $size, bool $rounded, float $scale): \GdImage
{
    $im = imagecreatetruecolor($size, $size);
    imagealphablending($im, false);
    imagesavealpha($im, true);
    imagefilledrectangle($im, 0, 0, $size, $size, imagecolorallocatealpha($im, 0, 0, 0, 127));

    // 地（角丸はOS側で切られない "any" 用だけ）
    $paper = imagecolorallocate($im, ...PAPER);
    if ($rounded) {
        $r = (int) ($size * 0.22);
        imagefilledrectangle($im, $r, 0, $size - $r, $size, $paper);
        imagefilledrectangle($im, 0, $r, $size, $size - $r, $paper);
        foreach ([[$r, $r], [$size - $r, $r], [$r, $size - $r], [$size - $r, $size - $r]] as [$cx, $cy]) {
            imagefilledellipse($im, $cx, $cy, $r * 2, $r * 2, $paper);
        }
    } else {
        imagefilledrectangle($im, 0, 0, $size, $size, $paper);
    }

    // 文字: 縮小しながら面積平均で濃さを取り、朱色を地に混ぜる
    $gh = count($glyph);
    $gw = count($glyph[0]);
    $k = $size * $scale / max($gw, $gh);         // 元画像1px → アイコン上の大きさ
    $ox = ($size - $gw * $k) / 2;
    $oy = ($size - $gh * $k) / 2;
    for ($y = 0; $y < $size; $y++) {
        for ($x = 0; $x < $size; $x++) {
            $sx1 = (int) floor(($x - $ox) / $k);
            $sy1 = (int) floor(($y - $oy) / $k);
            $sx2 = (int) ceil(($x + 1 - $ox) / $k);
            $sy2 = (int) ceil(($y + 1 - $oy) / $k);
            $sum = 0;
            $n = 0;
            for ($sy = max(0, $sy1); $sy < min($gh, $sy2); $sy++) {
                for ($sx = max(0, $sx1); $sx < min($gw, $sx2); $sx++) {
                    $sum += $glyph[$sy][$sx];
                    $n++;
                }
            }
            if ($n === 0 || $sum === 0) {
                continue;
            }
            $a = $sum / max($n, ($sx2 - $sx1) * ($sy2 - $sy1));
            $c = [];
            foreach ([0, 1, 2] as $i) {
                $c[] = (int) round(PAPER[$i] + (INK[$i] - PAPER[$i]) * $a);
            }
            imagesetpixel($im, $x, $y, imagecolorallocate($im, ...$c));
        }
    }

    return $im;
}

$glyph = extractGlyph();
$dir = __DIR__.'/../public/icons';
@mkdir($dir, 0755, true);

$files = [
    // [ファイル名, サイズ, 角丸, 文字の大きさ(マスク対応は内側80%に収める)]
    ['icon-192.png', 192, true, 0.74],
    ['icon-512.png', 512, true, 0.74],
    ['icon-maskable-512.png', 512, false, 0.58],
    ['apple-touch-icon.png', 180, false, 0.70],
    ['favicon-32.png', 32, true, 0.86],
];

foreach ($files as [$name, $size, $rounded, $scale]) {
    $im = draw($glyph, $size, $rounded, $scale);
    imagepng($im, "{$dir}/{$name}", 9);
    imagedestroy($im);
    echo "generated: {$name} ({$size}px)\n";
}
