<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<!-- Breadcrumb -->
<div style="margin-bottom: 2rem;">
    <a href="/?url=campaigns/index" style="color: #6B7280; text-decoration: none;">&larr; Tüm Kampanyalara Dön</a>
</div>

<div class="header" style="align-items: flex-start; flex-direction: column;">
    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
        <span
            style="background: #EFF6FF; color: #1D4ED8; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.875rem; font-weight: 600;">
            <?= htmlspecialchars($data['campaign']['platform_name']) ?>
        </span>
        <h1 class="page-title" style="margin: 0;"><?= htmlspecialchars($data['campaign']['name']) ?></h1>
    </div>
    <div style="color: #6B7280; font-size: 0.875rem;">
        Hedef: <?= htmlspecialchars($data['campaign']['city_name'] ?? 'Genel') ?> |
        Kitle:
        <?= htmlspecialchars($data['campaign']['age_range'] . ' - ' . ($data['campaign']['gender'] === 'All' ? 'Tümü' : ($data['campaign']['gender'] === 'Male' ? 'Erkek' : 'Kadın'))) ?>
    </div>
</div>

<!-- Info Cards Overview -->
<div class="grid-container" style="margin-bottom: 2rem;">
    <div class="card">
        <div class="card-title">Bütçe Durumu</div>
        <div class="card-value"><?= number_format($data['campaign']['total_spend'], 2) ?> ₺</div>
        <div style="color: #6B7280; font-size: 0.875rem; margin-top: 0.5rem;">
            Toplam Bütçe: <?= number_format($data['campaign']['budget'], 2) ?> ₺
        </div>
        <!-- Progress Bar -->
        <div
            style="width: 100%; background-color: #E5E7EB; height: 8px; border-radius: 4px; margin-top: 0.75rem; overflow: hidden;">
            <?php
            $percent = ($data['campaign']['budget'] > 0) ? ($data['campaign']['total_spend'] / $data['campaign']['budget']) * 100 : 0;
            $percent = min($percent, 100);
            ?>
            <div
                style="height: 100%; width: <?= $percent ?>%; background-color: <?= $percent > 90 ? '#EF4444' : '#3B82F6' ?>;">
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-title">Toplam Erişim (Impressions)</div>
        <div class="card-value"><?= number_format($data['campaign']['total_impressions']) ?></div>
        <div style="color: #6B7280; font-size: 0.875rem; margin-top: 0.5rem;">
            Beklenti: <?= number_format($data['campaign']['budget'] * 2.5) // Simple dummy logic for expectation ?>
        </div>
    </div>
    <div class="card">
        <div class="card-title">Zaman Çizelgesi</div>
        <div style="font-size: 1.125rem; font-weight: 600; color: #111827;">
            <?= date('d M Y', strtotime($data['campaign']['start_date'])) ?>
        </div>
        <div style="color: #6B7280; font-size: 0.875rem; margin: 0.25rem 0;">&darr;</div>
        <div style="font-size: 1.125rem; font-weight: 600; color: #111827;">
            <?= date('d M Y', strtotime($data['campaign']['end_date'])) ?>
        </div>
        <div style="margin-top: 0.5rem;">
            <?php
            $today = time();
            $end = strtotime($data['campaign']['end_date']);
            if ($today > $end) {
                echo '<span style="color: #10B981; font-weight: 600;">Tamamlandı</span>';
            } else {
                echo '<span style="color: #3B82F6; font-weight: 600;">Devam Ediyor</span>';
            }
            ?>
        </div>
    </div>
</div>

<!-- Detailed Daily Chart -->
<div class="card" style="margin-bottom: 2rem;">
    <div class="card-title">Günlük Performans Analizi</div>
    <div style="height: 400px; width: 100%;">
        <canvas id="campaignTrendChart"></canvas>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const historyData = <?= json_encode($data['history']) ?>;

        const dates = historyData.map(d => d.date);
        const impressions = historyData.map(d => d.impressions);
        const spend = historyData.map(d => d.spend);
        const conversions = historyData.map(d => d.conversions);

        const ctx = document.getElementById('campaignTrendChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar', // Mixed type
            data: {
                labels: dates,
                datasets: [
                    {
                        type: 'line',
                        label: 'Harcama (₺)',
                        data: spend,
                        borderColor: '#EF4444',
                        borderWidth: 2,
                        yAxisID: 'y1',
                        order: 0
                    },
                    {
                        type: 'bar',
                        label: 'Dönüşüm (Conversions)',
                        data: conversions,
                        backgroundColor: '#10B981',
                        yAxisID: 'y2', // Conversions rarely align with spend scale
                        order: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        title: { display: true, text: 'Harcama (₺)' }
                    },
                    y2: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        title: { display: true, text: 'Dönüşüm Adedi' }
                    }
                }
            }
        });
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>