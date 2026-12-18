<?php

return [
    // দোকানের নাম (লোগোতে দেখাবে)
    'name' => env('SHOP_NAME', 'Shopora'),

    // যোগাযোগ
    'phone' => env('SHOP_PHONE', '09638-000000'),
    'email' => env('SHOP_EMAIL', 'support@shopora.com.bd'),

    // ডেলিভারি চার্জ (টাকা)
    'shipping' => [
        'inside'    => 60,   // ঢাকার ভিতরে
        'outside'   => 120,  // ঢাকার বাইরে
        'free_over' => 3000, // এর উপরে ফ্রি
    ],

    // পেমেন্ট নম্বর (Send Money / Personal)
    'pay' => [
        'bkash' => env('SHOP_BKASH', '01XXXXXXXXX'),
        'nagad' => env('SHOP_NAGAD', '01XXXXXXXXX'),
    ],
];
