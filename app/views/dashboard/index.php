<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<!-- KPI Kartları -->
<div class="grid-container">
    <div class="card">
        <div class="card-title">Toplam Harcama</div>
        <div class="card-value"><?= number_format($summary['total_spend'] ?? 0, 2) ?> ₺</div>
    </div>
    <div class="card">
        <div class="card-title">Toplam Gösterim</div>
        <div class="card-value"><?= number_format($summary['total_impressions'] ?? 0) ?></div>
    </div>
    <div class="card">
        <div class="card-title">Toplam Tıklama</div>
        <div class="card-value"><?= number_format($summary['total_clicks'] ?? 0) ?></div>
    </div>
    <div class="card">
        <div class="card-title">ROI (Dönüşüm/Harcama)</div>
        <div class="card-value">
            <?php
            $roi = ($summary['total_spend'] > 0) ? ($summary['total_conversions'] / $summary['total_spend']) : 0;
            echo number_format($roi * 100, 1) . '%';
            ?>
        </div>
    </div>
</div>

<!-- Grafikler -->
<div class="grid-container" style="grid-template-columns: 2fr 1fr;">
    <div class="chart-container">
        <div class="card-title">Son 30 Gün Performansı</div>
        <canvas id="trendChart"></canvas>
    </div>
    <div class="chart-container">
        <div class="card-title">Platform Harcamaları</div>
        <canvas id="platformChart"></canvas>
    </div>
</div>


<!-- Demografi Görselleştirmesi -->
<div class="grid-container" style="grid-template-columns: 1fr 1fr;">
    <div class="chart-container">
        <div class="card-title">Yaş Grubu Dağılımı (Harcama)</div>
        <canvas id="ageChart"></canvas>
    </div>
    <div class="chart-container">
        <div class="card-title">Cinsiyet Dağılımı</div>
        <canvas id="genderChart"></canvas>
    </div>
</div>

<!-- Ham Veri Tablosu (Karar Destek) -->
<div class="card">
    <div class="card-title" style="margin-bottom: 1rem;">Platform Performans Detayı</div>
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="text-align: left; background-color: #F9FAFB;">
                <th style="padding: 0.75rem;">Platform</th>
                <th style="padding: 0.75rem;">Toplam Harcama</th>
                <th style="padding: 0.75rem;">Gösterim</th>
                <th style="padding: 0.75rem;">BGBM (1k Başına Maliyet)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($platformStats as $stat): ?>
                <tr style="border-bottom: 1px solid #E5E7EB;">
                    <td style="padding: 0.75rem;"><?= htmlspecialchars($stat['platform']) ?></td>
                    <td style="padding: 0.75rem;"><?= number_format($stat['spend'], 2) ?> ₺</td>
                    <td style="padding: 0.75rem;"><?= number_format($stat['impressions']) ?></td>
                    <td style="padding: 0.75rem;">
                        <?php
                        $cpm = ($stat['impressions'] > 0) ? ($stat['spend'] / $stat['impressions']) * 1000 : 0;
                        echo number_format($cpm, 2) . ' ₺';
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>


<?php require_once __DIR__ . '/../layouts/footer.php'; ?>