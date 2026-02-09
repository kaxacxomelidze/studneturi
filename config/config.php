<?php
// /config/config.php
return [
  'db' => [
    // ✅ Change to your DB
    'dsn'  => 'mysql:host=localhost;dbname=YOUR_DB;charset=utf8mb4',
    'user' => 'YOUR_USER',
    'pass' => 'YOUR_PASS',
  ],

  // ✅ Admin credentials
  'admin_user' => 'admin',
  // Generate hash once: echo password_hash("YOUR_PASSWORD", PASSWORD_DEFAULT);
  'admin_pass_hash' => '$2y$10$REPLACE_WITH_YOUR_HASH',

  // uploads
  'upload_dir' => __DIR__ . '/../assets/news/uploads',
  'upload_url' => 'assets/news/uploads',
];
