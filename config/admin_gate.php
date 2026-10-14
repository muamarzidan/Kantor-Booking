<?php

declare(strict_types=1);

return [
    'pin_hash' => env('ADMIN_GATE_PIN_HASH'),
    'ttl_minutes' => (int) env('ADMIN_GATE_TTL_MINUTES', 240),
];
