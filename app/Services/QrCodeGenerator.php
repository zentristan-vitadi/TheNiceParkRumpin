<?php

namespace App\Services;

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class QrCodeGenerator
{
    public function svg(string $text, int $size = 220): string
    {
        $renderer = new ImageRenderer(new RendererStyle($size, 1), new SvgImageBackEnd);

        return (new Writer($renderer))->writeString($text);
    }

    /**
     * Generate a base64 SVG data URI for <img src="..."> in web & DomPDF.
     */
    public function dataUri(string $text, int $size = 220): string
    {
        return 'data:image/svg+xml;base64,'.base64_encode($this->svg($text, $size));
    }
}
