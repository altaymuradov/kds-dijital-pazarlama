<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="header" style="align-items: flex-start; flex-direction: column;">
    <h1 class="page-title" style="margin: 0;">Platform Verimlilik Analizi</h1>
    <p style="color: #6B7280; font-size: 0.875rem;">Bütçe optimizasyonu için platform karşılaştırması.</p>
</div>

<!-- Charts Row 1 -->
<div class="grid-container" style="grid-template-columns: 1fr 1fr; margin-bottom: 2rem;">
    <div class="chart-container">
        <div class="card-title">CPA (Maliyet / Edinme)</div>
        <canvas id="cpaChart"></canvas>
    </div>
    <div class="chart-container">
        <div class="card-title">ROAS (Harcama Getirisi)</div>
        <canvas id="roasChart"></canvas>
    </div>
</div>

<!-- Charts Row 2 -->
<div class="grid-container" style="grid-template-columns: 2fr 1fr; margin-bottom: 2rem;">
    <div class="chart-container">
        <div class="card-title">Verimlilik Matrisi (Harcama vs Dönüşüm)</div>
        <canvas id="scatterChart"></canvas>
        <p style="text-align: center; color: #6B7280; font-size: 0.75rem; margin-top: 5px;">
            En iyi bölge: Sol Üst (Düşük Harcama, Yüksek Dönüşüm)
        </p>
    </div>
    <div class="card">
        <div class="card-title">Platform Sıralaması (Etkinlik Puanı)</div>
        <table style="width: 100%; margin-top: 1rem; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left; font-size: 0.875rem; color: #6B7280; border-bottom: 1px solid #E5E7EB;">
                    <th style="padding: 0.5rem;">Sıra</th>
                    <th style="padding: 0.5rem;">Platform</th>
                    <th style="padding: 0.5rem; text-align: right;">ROAS</th>
                </tr>
            </thead>
            <tbody>
                <?php $rank = 1;
                foreach ($data['platforms'] as $platform): ?>
                    <tr style="border-bottom: 1px solid #F3F4F6;">
                        <td style="padding: 0.75rem; font-weight: 600; color: #111827;">#<?= $rank++ ?></td>
                        <td style="padding: 0.75rem;">
                            <?= htmlspecialchars($platform['platform_name']) ?>
                        </td>
                        <td
                            style="padding: 0.75rem; text-align: right; font-weight: 600; color: <?= $platform['roas'] >= 5 ? '#10B981' : ($platform['roas'] >= 3 ? '#3B82F6' : '#EF4444') ?>;">
                            <?= number_format($platform['roas'], 2) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const platforms = <?= json_encode($data['platforms']) ?>;
        const names = platforms.map(p => p.platform_name);
        const cpas = platforms.map(p => parseFloat(p.cpa));
        const roas = platforms.map(p => parseFloat(p.roas));

        // CPA Chart (Bar) - Lower is better (Red color if high)
        new Chart(document.getElementById('cpaChart'), {
            type: 'bar',
            data: {
                labels: names,
                datasets: [{
                    label: 'CPA (₺)',
                    data: cpas,
                    backgroundColor: '#EF4444',
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, title: { display: true, text: 'Maliyet (TL)' } } }
            }
        });

        // ROAS Chart (Bar) - Higher is better (Green color)
        new Chart(document.getElementById('roasChart'), {
            type: 'bar',
            data: {
                labels: names,
                datasets: [{
                    label: 'ROAS',
                    data: roas,
                    backgroundColor: '#10B981',
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, title: { display: true, text: 'Getiri Kat sayısı' } } }
            }
        });

        // Scatter Plot (Spend vs Conversions)
        const scatterData = platforms.map(p => ({
            x: parseFloat(p.total_spend),
            y: parseInt(p.total_conversions),
            label: p.platform_name
        }));

        new Chart(document.getElementById('scatterChart'), {
            type: 'scatter',
            data: {
                datasets: [{
                    label: 'Platformlar',
                    data: scatterData,
                    backgroundColor: '#3B82F6',
                    pointRadius: 8,
                    pointHoverRadius: 10
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                return ctx.raw.label + ': ' + ctx.raw.y + ' Satış / ' + ctx.raw.x + ' TL';
                            }
                        }
                    },
                    legend: { display: false }
                },
                scales: {
                    x: { title: { display: true, text: 'Toplam Harcama (TL)' }, beginAtZero: true },
                    y: { title: { display: true, text: 'Toplam Dönüşüm (Adet)' }, beginAtZero: true }
                }
            }
        });
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>