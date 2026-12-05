<?php

return [
    // BulkSMSBD-compatible gateway. Set these in .env:
    // SMS_API_KEY=your-key  SMS_SENDER_ID=your-approved-sender-id
    'url' => env('SMS_API_URL', 'https://bulksmsbd.net/api/smsapi'),
    'api_key' => env('SMS_API_KEY'),
    'sender_id' => env('SMS_SENDER_ID'),
];
