<?php

namespace App\Services;

class BarcodeService
{
    /**
     * Generate an SVG Code128 barcode representation.
     */
    public function generateCode128Svg(string $text, int $height = 60, int $width = 2): string
    {
        $code128Patterns = [
            '212222', '222122', '222221', '121223', '121322', '131222', '122213', '122312', '132212', '221213',
            '221312', '231212', '112232', '122132', '122231', '113222', '123122', '123221', '223211', '221132',
            '221231', '213212', '223112', '312131', '311222', '321122', '321221', '312212', '322112', '322211',
            '212123', '212321', '232121', '111323', '131123', '131321', '112313', '132113', '132311', '211313',
            '231113', '231311', '112133', '112331', '132131', '113123', '113321', '133121', '313121', '211331',
            '231131', '213113', '213311', '213131', '311123', '311321', '331121', '312113', '312311', '332111',
            '314111', '221411', '431111', '111224', '111422', '121124', '121421', '141122', '141221', '112214',
            '112412', '122114', '122411', '142112', '142211', '241211', '221114', '413111', '241112', '134111',
            '111242', '121142', '121241', '114212', '124112', '124211', '411212', '421112', '421211', '212141',
            '214121', '412121', '111143', '111341', '131141', '114113', '114311', '411113', '411311', '113141',
            '114131', '311141', '411131', '211412', '211214', '211232', '2331112',
        ];

        // Start B pattern (index 104)
        $startB = 104;
        $checksum = $startB;
        $patternSequence = [$code128Patterns[$startB]];

        $chars = str_split($text);
        foreach ($chars as $i => $char) {
            $code = ord($char) - 32;
            if ($code < 0 || $code > 95) {
                $code = 0;
            }
            $checksum += ($i + 1) * $code;
            $patternSequence[] = $code128Patterns[$code] ?? $code128Patterns[0];
        }

        // Checksum pattern
        $checkIndex = $checksum % 103;
        $patternSequence[] = $code128Patterns[$checkIndex] ?? $code128Patterns[0];

        // Stop pattern (index 106)
        $patternSequence[] = $code128Patterns[106];

        $bars = '';
        $x = 10;
        foreach ($patternSequence as $p) {
            $lens = str_split($p);
            $draw = true;
            foreach ($lens as $l) {
                $w = (int) $l * $width;
                if ($draw) {
                    $bars .= "<rect x=\"{$x}\" y=\"5\" width=\"{$w}\" height=\"{$height}\" fill=\"#1B2E23\" />";
                }
                $x += $w;
                $draw = ! $draw;
            }
        }

        $totalWidth = $x + 10;
        $svgHeight = $height + 10;

        return "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 {$totalWidth} {$svgHeight}\" width=\"100%\" height=\"{$svgHeight}\">{$bars}</svg>";
    }

    /**
     * Generate an SVG QR-Matrix representation for booking code.
     */
    public function generateQrPlaceholderSvg(string $code, int $size = 140): string
    {
        // Deterministic pseudo-grid based on md5 hash of code for a crisp visual QR aesthetic
        $hash = md5($code);
        $gridSize = 25;
        $moduleSize = $size / $gridSize;

        $rects = '';

        // Standard 3 Finder patterns at top-left, top-right, bottom-left
        $drawFinder = function ($ox, $oy) use (&$rects, $moduleSize) {
            // Outer 7x7
            $x = $ox * $moduleSize;
            $y = $oy * $moduleSize;
            $s7 = 7 * $moduleSize;
            $s5 = 5 * $moduleSize;
            $s3 = 3 * $moduleSize;
            $rects .= "<rect x=\"{$x}\" y=\"{$y}\" width=\"{$s7}\" height=\"{$s7}\" fill=\"#1B2E23\" />";
            // White 5x5 inside
            $x1 = ($ox + 1) * $moduleSize;
            $y1 = ($oy + 1) * $moduleSize;
            $rects .= "<rect x=\"{$x1}\" y=\"{$y1}\" width=\"{$s5}\" height=\"{$s5}\" fill=\"#FFFFFF\" />";
            // Black 3x3 inside
            $x2 = ($ox + 2) * $moduleSize;
            $y2 = ($oy + 2) * $moduleSize;
            $rects .= "<rect x=\"{$x2}\" y=\"{$y2}\" width=\"{$s3}\" height=\"{$s3}\" fill=\"#1B2E23\" />";
        };

        $drawFinder(1, 1);
        $drawFinder($gridSize - 8, 1);
        $drawFinder(1, $gridSize - 8);

        // Fill data matrix deterministically
        for ($r = 0; $r < $gridSize; $r++) {
            for ($c = 0; $c < $gridSize; $c++) {
                // Skip finder areas
                if (($r < 9 && $c < 9) || ($r < 9 && $c >= $gridSize - 9) || ($r >= $gridSize - 9 && $c < 9)) {
                    continue;
                }

                $hashIdx = ($r * $gridSize + $c) % 32;
                $val = hexdec($hash[$hashIdx]);
                if (($val + $r + $c) % 2 === 0) {
                    $x = $c * $moduleSize;
                    $y = $r * $moduleSize;
                    $rects .= "<rect x=\"{$x}\" y=\"{$y}\" width=\"{$moduleSize}\" height=\"{$moduleSize}\" fill=\"#1B2E23\" />";
                }
            }
        }

        return "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 {$size} {$size}\" width=\"{$size}\" height=\"{$size}\" class=\"mx-auto rounded-lg bg-white p-1 shadow-sm\">{$rects}</svg>";
    }
}
