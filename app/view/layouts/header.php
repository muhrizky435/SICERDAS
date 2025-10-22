  <?php
  $base_url = 'http://localhost/sicerdas/';

  if (!defined('BASE_URL')) {
    // Sesuaikan nama folder utama proyek kamu di htdocs
    define('BASE_URL', '/sicerdas/app/view/page/');
  }

  ?>

  <!DOCTYPE html>
  <html lang="id">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SICERDAS | Sistem Deteksi Dini Depresi & Kecemasan</title>
    <link rel="apple-touch-icon" sizes="180x180" href="../../../assets/img/favicon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="../../../assets/img/favicon.png">
    <link rel="icon" type="image/png" sizes="16x16" href="../../../assets/img/favicon.png">

    <script src="https://cdn.tailwindcss.com"></script>

    <!-- css -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>app/assets/css/style.css">

    <!-- font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Tambah font modern -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
      body {
        font-family: 'Inter', sans-serif;
      }
    </style>
  </head>

  <body class="flex flex-col min-h-screen bg-gray-50">