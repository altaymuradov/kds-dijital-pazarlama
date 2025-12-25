<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($data['title']) ? $data['title'] : 'Digital Marketing DSS' ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="/css/style.css">
</head>

<aside class="sidebar">
    <div class="brand">🚀 KDS Pazarlama</div>
    <nav>
        <a href="/" class="nav-link active">Panel</a>
        <a href="/?url=campaigns/index" class="nav-link">Kampanyalar</a>
        <a href="/?url=funnel/index" class="nav-link">Dönüşüm Hunisi</a>
        <a href="/?url=trends/index" class="nav-link">Trend Analizi</a>
        <a href="/?url=comparison/index" class="nav-link">Verimlilik Analizi</a>
        <a href="#" class="nav-link">Raporlar</a>
        <a href="#" class="nav-link">Ayarlar</a>
        <hr style="border:0; border-top: 1px solid #374151; margin: 1rem 0;">
        <a href="#" class="nav-link" style="color: #F87171;">🛠️ Kurulumu Çalıştır</a>
    </nav>
</aside>
<main class="main-content">
    <header class="header">
        <h1 class="page-title">Genel Bakış</h1>
    </header>
    <div class="content-wrapper">