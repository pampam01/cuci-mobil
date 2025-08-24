<?php

Broadcast::channel('order.{orderId}', function ($user, $orderId) {
    // Untuk saat ini kita izinkan semua, karena pelanggan tidak login.
    // Di aplikasi production, ini bisa diamankan dengan session atau signed URL.
    return true;
});