<?php

return [
    'price' => (int) env('TICKET_PRICE', 25000),
    'booking_expiry_minutes' => (int) env('TICKET_BOOKING_EXPIRY_MINUTES', 15),
];
