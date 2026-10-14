<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Booking;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class BookingQrCodeService
{
    public function generateDataUri(Booking $booking): string
    {
        $url = route('booking.verify', $booking);

        $options = new QROptions([
            'version' => 5,
            'addQuietzone' => true,
            'quietzoneSize' => 1,
        ]);

        return (new QRCode($options))->render($url);
    }
}
