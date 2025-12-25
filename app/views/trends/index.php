<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="header" style="align-items: flex-start; flex-direction: column;">
    <h1 class="page-title" style="margin: 0;">Zaman Bazlı Performans Trendleri</h1>
    <p style="color: #6B7280; font-size: 0.875rem;">Zaman içindeki değişimleri ve anomalileri inceleyin.</p>
</div>

<!-- Filters -->
<div class="card" style="margin-bottom: 2rem; padding: 1.5rem;">
    <form method="GET" action="/" style="display: flex; gap: 1rem; align-items: flex-end;">
        <input type="hidden" name="url" value="trends/index">

        <div style="flex: 1;">
            <label style="display: block; font-size: 0.875rem; color: #374151; margin-bottom: 0.5rem;">Başlangıç
                Tarihi</label>
            <input type="date" name="start_date" value="<?= $data['filters']['start_date'] ?>"
                style="width: 100%; padding: 0.5rem; border: 1px solid #D1D5DB; border-radius: 0.375rem;">
        </div>

        <div style="flex: 1;">
            <label style="display: block; font-size: 0.875rem; color: #374151; margin-bottom: 0.5rem;">Bitiş
                Tarihi</label>
            <input type="date" name="end_date" value="<?= $data['filters']['end_date'] ?>"
                style="width: 100%; padding: 0.5rem; border: 1px solid #D1D5DB; border-radius: 0.375rem;">
        </div>

        <div style="flex: 1;">
            <label style="display: block; font-size: 0.875rem; color: #374151; margin-bottom: 0.5rem;">Platform</label>
            <select name="platform_id"
                style="width: 100%; padding: 0.5rem; border: 1px solid #D1D5DB; border-radius: 0.375rem;">
                <option value="all">Tümü</option>
                <?php foreach ($data['platforms'] as $platform): ?>
                    <option value="<?= $platform['id'] ?>" <?= $data['filters']['platform_id'] == $platform['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($platform['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit"
            style="background-color: #2563EB; color: white; padding: 0.5rem 1.5rem; border: none; border-radius: 0.375rem; cursor: pointer; height: 38px;">
            Filtrele
        </button>
    </form>
</div>

<div class="grid-container" style="grid-template-columns: 3fr 1fr;">
    <!-- Main Trend Chart -->
    <div class="card">
        <div class="card-title">Dönüşüm & Harcama Trendi</div>
        <div style="height: 450px; width: 100%;">
            <canvas id="trendAnalysisChart"></canvas>
        </div>
    </div>

    <!-- Anomalies & Insights -->
    <div class="card">
        <div class="card-title">Tespit Edilen Anomaliler</div>
        <div style="margin-top: 1rem; max-height: 450px; overflow-y: auto;">
            <?php if (empty($data['anomalies'])): ?>
                <p style="color: #6B7280; font-size: 0.875rem;">Bu tarih aralığında belirgin bir anomali bulunamadı.</p>
            <?php else: ?>
                <?php foreach ($data['anomalies'] as $anomaly): ?>
                    <div
                        style="padding: 0.75rem; border-left: 4px solid <?= $anomaly['type'] === 'Spike' ? '#10B981' : '#EF4444' ?>; background: #F9FAFB; margin-bottom: 0.75rem; border-radius: 0 0.375rem 0.375rem 0;">
                        <div style="font-weight: 600; font-size: 0.875rem; color: #111827;">
                            <?= date('d M Y', strtotime($anomaly['date'])) ?>
                        </div>
                        <div style="font-size: 0.875rem; color: #374151; margin-top: 0.25rem;">
                            <?= $anomaly['type'] === 'Spike' ? '📈 Ani Yükseliş' : '📉 Ani Düşüş' ?>
                        </div>
                        <div style="font-size: 0.75rem; color: #6B7280; margin-top: 0.25rem;">
                            Değer: <?= number_format($anomaly['value']) ?> (Ort: <?= $anomaly['mean'] ?>)
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const rawData = <?= json_encode($data['dailyData']) ?>;
        const movingAvgs = <?= json_encode($data['movingAverages']) ?>;

        const dates = rawData.map(d => d.date);
        const spend = rawData.map(d => parseFloat(d.total_spend));
        const conversions = rawData.map(d => parseInt(d.total_conversions));

        const ctx = document.getElementById('trendAnalysisChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: dates,
                datasets: [
                    {
                        label: 'Harcama (₺)',
                        data: spend,
                        borderColor: '#9CA3AF',
                        borderDash: [5, 5],
                        borderWidth: 1,
                        yAxisID: 'y1',
                        pointRadius: 0,
                        tension: 0.1
                    },
                    {
                        label: 'Dönüşümler (Günlük)',
                        data: conversions,
                        borderColor: '#3B82F6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        yAxisID: 'y2',
                        fill: true,
                        tension: 0.3
                    },
                    {
                        label: '7 Günlük Hareketli Ort. (Dönüşüm)',
                        data: movingAvgs,
                        borderColor: '#10B981', // Green trend line
                        borderWidth: 2,
                        yAxisID: 'y2',
                        pointRadius: 0,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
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
                        title: { display: true, text: 'Dönüşüm Sayısı' }
                    }
                }
            }
        });
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>