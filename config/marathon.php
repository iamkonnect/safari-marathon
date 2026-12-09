<?php

return [
    'name' => 'Safari International Marathon',
    // Share of the total taken when a runner chooses "deposit". Placeholder: decide with the organiser.
    'deposit_percent' => (int) env('MARATHON_DEPOSIT_PERCENT', 50),
    // Gateway driver: "fake" for local development, then your chosen aggregator.
    'gateway' => env('PAYMENT_GATEWAY', 'fake'),
    'webhook_secret' => env('PAYMENT_WEBHOOK_SECRET'),
];
