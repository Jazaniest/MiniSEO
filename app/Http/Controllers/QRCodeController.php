<?php

namespace App\Http\Controllers;

use App\Models\Target;
use SimpleSoftwareIO\QrCode\Generator;

class QRCodeController
{
    public function generate($targetNumber)
    {
        $target = Target::where('target_number', $targetNumber)->firstOrFail();

        $qrCode = Generator::size(200)
            ->color(0, 0, 0)
            ->backgroundColor(255, 255, 255)
            ->generate(url('/score/target/' . $target->target_number));

        return response(
            $qrCode,
            200,
            [
                'Content-Type' => 'image/svg+xml',
                'Content-Disposition' => 'inline; filename="qr-' . $target->target_number . '.svg"',
            ]
        );
    }
}
