<?php

return [
    // IP yang tidak dicatat (pisahkan dengan koma), mis. IP kantor/rumah: TRACK_IGNORE_IPS=1.2.3.4,5.6.7.8
    'ignore_ips' => array_filter(array_map('trim', explode(',', (string) env('TRACK_IGNORE_IPS', '')))),

    // Data kunjungan, klik, dan aktivitas yang lebih tua dari ini dihapus oleh `php artisan stats:prune`
    'keep_days' => (int) env('STATS_KEEP_DAYS', 400),
];
