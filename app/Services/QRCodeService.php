<?php

namespace App\Services;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;

class QRCodeService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function pngForUrl(string $url, int $size = 300): string
    {
        $result = (new Builder)
            ->build(
                data: $url,
                size: $size,
                margin: 10,
                errorCorrectionLevel: ErrorCorrectionLevel::Medium,
                roundBlockSizeMode: RoundBlockSizeMode::Margin,
            );

        return $result->getString();
    }
}
