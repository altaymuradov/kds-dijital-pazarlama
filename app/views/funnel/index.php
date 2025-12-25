<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="header" style="align-items: flex-start; flex-direction: column;">
    <h1 class="page-title" style="margin: 0;">Dönüşüm Hunisi Analizi</h1>
    <p style="color: #6B7280; font-size: 0.875rem;">Platform bazlı performans ve kayıp analizi</p>
</div>

<!-- KPI Cards -->
<div class="grid-container" style="grid-template-columns: repeat(4, 1fr); margin-bottom: 2rem;">
    <div class="card">
        <div class="card-title">Tıklama Oranı (CTR)</div>
        <div class="card-value" style="color: #3B82F6;"><?= number_format($data['kpi']['ctr'], 2) ?>%</div>
        <div style="font-size: 0.75rem; color: #6B7280; margin-top: 5px;">Hedef: 2.0%</div>
    </div>
    <div class="card">
        <div class="card-title">Dönüşüm Oranı (CVR)</div>
        <div class="card-value" style="color: #10B981;"><?= number_format($data['kpi']['cvr'], 2) ?>%</div>
        <div style="font-size: 0.75rem; color: #6B7280; margin-top: 5px;">Tıklama -> Satın Alma</div>
    </div>
    <div class="card">
        <div class="card-title">Maliyet / Edinme (CPA)</div>
        <div class="card-value" style="color: #EF4444;"><?= number_format($data['kpi']['cpa'], 2) ?> ₺</div>
        <div style="font-size: 0.75rem; color: #6B7280; margin-top: 5px;">Ort. maliyet</div>
    </div>
    <div class="card">
        <div class="card-title">ROAS (Tahmini)</div>
        <div class="card-value" style="color: #8B5CF6;"><?= number_format($data['kpi']['roas'], 2) ?>x</div>
        <div style="font-size: 0.75rem; color: #6B7280; margin-top: 5px;">Getiri / Harcama</div>
    </div>
</div>

<div class="grid-container" style="grid-template-columns: 2fr 1fr;">
    <!-- Main Funnel Chart -->
    <div class="card">
        <div class="card-title">Toplam Dönüşüm Hunisi</div>
        <div style="height: 400px; width: 100%;">
            <canvas id="mainFunnelChart"></canvas>
        </div>
    </div>

    <!-- Funnel Table -->
    <div class="card">
        <div class="card-title">Adım Özeti</div>
        <table style="width: 100%; margin-top: 1rem; border-collapse: collapse;">
            <tbody>
                <tr style="border-bottom: 1px solid #E5E7EB;">
                    <td style="padding: 0.75rem; font-weight: 500;">Gösterim</td>
                    <td style="padding: 0.75rem; text-align: right;">
                        <?= number_format($data['totals']['impressions']) ?></td>
                </tr>
                <tr style="border-bottom: 1px solid #E5E7EB;">
                    <td style="padding: 0.75rem; font-weight: 500;">Tıklama</td>
                    <td style="padding: 0.75rem; text-align: right;"><?= number_format($data['totals']['clicks']) ?>
                    </td>
                </tr>
                <tr style="border-bottom: 1px solid #E5E7EB;">
                    <td style="padding: 0.75rem; font-weight: 500;">Sepete Ekleme</td>
                    <td style="padding: 0.75rem; text-align: right;">
                        <?= number_format($data['totals']['add_to_cart']) ?></td>
                </tr>
                <tr style="border-bottom: 1px solid #E5E7EB;">
                    <td style="padding: 0.75rem; font-weight: 500; color: #10B981;">Satın Alma</td>
                    <td style="padding: 0.75rem; text-align: right; font-weight: 700; color: #10B981;">
                        <?= number_format($data['totals']['conversions']) ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Comparison Chart -->
<div class="card" style="margin-top: 2rem;">
    <div class="card-title">Platform Kıyaslaması (Dönüşüm Adetleri)</div>
    <div style="height: 350px; width: 100%;">
        <canvas id="comparisonChart"></canvas>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Main Funnel Chart
        const ctxFunnel = document.getElementById('mainFunnelChart').getContext('2d');
        const totals = <?= json_encode($data['totals']) ?>;

        // Funnel visual data: Using log scale representation often helps, but here linear is requested.
        // However, impressions are huge compared to conversions, so a mixed or dual axis might be messy.
        // A simple bar chart works best for funnel steps.
        new Chart(ctxFunnel, {
            type: 'bar',
            data: {
                labels: ['Gösterim', 'Tıklama', 'Sepete Ekleme', 'Satın Alma'],
                datasets: [{
                    label: 'Kullanıcı Sayısı',
                    data: [totals.impressions, totals.clicks, totals.add_to_cart, totals.conversions],
                    backgroundColor: [
                        '#9CA3AF', // Gray for top of funnel
                        '#3B82F6', // Blue for Interest
                        '#F59E0B', // Orange for Intent
                        '#10B981'  // Green for Action
                    ],
                    barPercentage: 0.6
                }]
            },
            options: {
                indexAxis: 'y', // Horizontal funnel
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                }
            }
        });

        // 2. Comparison Chart
        const ctxComp = document.getElementById('comparisonChart').getContext('2d');
        const platforms = <?= json_encode($data['platforms']) ?>;

        // Extracting data for grouped bar chart
        // We'll compare CVR (Conversion Rate) per platform as it's a fair metric
        // Or we can show absolute conversions. Let's do Absolute Conversions and CPA.
        const labels = platforms.map(p => p.platform_name);
        const convs = platforms.map(p => p.total_conversions);
        const cpks = platforms.map(p => (p.total_conversions > 0 ? (p.total_spend / p.total_conversions) : 0));

        new Chart(ctxComp, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Toplam Satış (Adet)',
                        data: convs,
                        backgroundColor: '#10B981',
                        order: 1
                    },
                    {
                        type: 'line',
                        label: 'Maliyet / Satış (CPA ₺)',
                        data: cpks,
                        borderColor: '#EF4444',
                        borderWidth: 2,
                        yAxisID: 'y1',
                        order: 0
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        title: { display: true, text: 'CPA (₺)' }
                    }
                }
            }
        });
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>