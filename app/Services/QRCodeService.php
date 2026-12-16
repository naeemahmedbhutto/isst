<?php

namespace App\Services;

use Milon\Barcode\DNS2D;

class QRCodeService
{
    private static bool $loaded = false;

    private static function ensureBarcodeLoaded(): bool
    {
        if (self::$loaded || class_exists(DNS2D::class)) {
            self::$loaded = true;
            return true;
        }

        $qrFile = base_path('vendor/milon/barcode/src/Milon/Barcode/QRcode.php');
        $dnsFile = base_path('vendor/milon/barcode/src/Milon/Barcode/DNS2D.php');

        if (is_file($qrFile) && is_file($dnsFile)) {
            require_once $qrFile;
            require_once $dnsFile;
            self::$loaded = class_exists(DNS2D::class);
            return self::$loaded;
        }

        return false;
    }

    /**
     * Generate Base64 data URI for <img> src (PNG when GD/Imagick available, SVG fallback otherwise).
     */
    public static function pngDataUri(string $content, int $w = 4, int $h = 4): string
    {
        try {
            if (self::ensureBarcodeLoaded()) {
                $dns = new DNS2D();

                if (function_exists('imagecreate') || extension_loaded('imagick')) {
                    $base64 = $dns->getBarcodePNG($content, 'QRCODE', $w, $h);
                    if (is_string($base64) && $base64 !== '') {
                        return 'data:image/png;base64,' . $base64;
                    }
                }

                $svg = $dns->getBarcodeSVG($content, 'QRCODE', $w, $h);
                if (is_string($svg) && $svg !== '') {
                    return 'data:image/svg+xml;base64,' . base64_encode($svg);
                }
            }
        } catch (\Throwable $e) {
            // Fall through to static QR fallback
        }

        return asset('images/qr_code.png');
    }

    /**
     * Generate raw PNG binary string.
     */
    public static function pngBinary(string $content, int $w = 4, int $h = 4): string
    {
        if (!self::ensureBarcodeLoaded()) {
            return '';
        }
        $dns = new DNS2D();
        $base64 = $dns->getBarcodePNG($content, 'QRCODE', $w, $h);
        return is_string($base64) ? (base64_decode($base64) ?: '') : '';
    }

    /**
     * Generate raw SVG string.
     */
    public static function svg(string $content, int $w = 4, int $h = 4): string
    {
        if (!self::ensureBarcodeLoaded()) {
            return '';
        }
        $dns = new DNS2D();
        $svg = $dns->getBarcodeSVG($content, 'QRCODE', $w, $h);
        return is_string($svg) ? $svg : '';
    }
}
