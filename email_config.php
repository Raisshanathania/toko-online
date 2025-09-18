<?php
// File: email_config.php

// Konfigurasi email (untuk penggunaan dalam lingkungan produksi, sebaiknya gunakan environment variables)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'tokopink@example.com');
define('SMTP_PASSWORD', 'password_rahasia');
define('SMTP_ENCRYPTION', 'tls');

// Email pengirim
define('EMAIL_FROM', 'tokopink@example.com');
define('EMAIL_FROM_NAME', 'Rumah Fashion');

// Subjek email default
define('EMAIL_SUBJECT_ORDER', 'Konfirmasi Pesanan #');
define('EMAIL_SUBJECT_STATUS', 'Update Status Pesanan #');
?>