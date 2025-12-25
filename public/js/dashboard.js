document.addEventListener('DOMContentLoaded', function () {

    // 1. Trend ve Platform Verileri (Mevcut)
    fetch('/?url=dashboard/getChartData')
        .then(response => response.json())
        .then(data => {
            renderTrendChart(data);
        })
        .catch(err => console.error('Trend verisi hatası:', err));

    // Platform Grafiği (Dinamik)
    fetch('/?url=dashboard/getPlatformData')
        .then(response => response.json())
        .then(data => {
            renderPlatformChart(data);
        })
        .catch(err => console.error('Platform verisi hatası:', err));

    // 2. Demografik Veriler (YENİ)
    fetch('/?url=dashboard/getDemographicData')
        .then(response => response.json())
        .then(data => {
            renderDemographicCharts(data);
        })
        .catch(err => console.error('Demografi verisi hatası:', err));
});

function renderTrendChart(data) {
    const ctx = document.getElementById('trendChart').getContext('2d');
    const dates = data.map(item => item.date);
    const impressions = data.map(item => item.impressions);
    const spend = data.map(item => item.spend);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: dates,
            datasets: [
                {
                    label: 'Gösterim',
                    data: impressions,
                    borderColor: '#4F46E5',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    yAxisID: 'y1',
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Harcama (₺)',
                    data: spend,
                    borderColor: '#10B981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    yAxisID: 'y2',
                    fill: true,
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            interaction: { mode: 'index', intersect: false },
            scales: {
                y1: { type: 'linear', display: true, position: 'left', title: { display: true, text: 'Gösterim' } },
                y2: { type: 'linear', display: true, position: 'right', title: { display: true, text: 'Harcama (₺)' }, grid: { drawOnChartArea: false } }
            }
        }
    });
}

function renderPlatformChart(data) {
    const ctxP = document.getElementById('platformChart').getContext('2d');
    const labels = data.map(d => d.name);
    const values = data.map(d => d.spend);

    // Modern colors for 8+ platforms
    const colors = [
        '#3b5998', // FB
        '#E1306C', // Insta
        '#4285F4', // Google
        '#0077b5', // LinkedIn
        '#000000', // TikTok (Use black/dark for contrast) --> TikTok is usually Black/Red/Teal. Let's use darker teal.
        '#1DA1F2', // Twitter/X (Blue)
        '#BD081C', // Pinterest (Red)
        '#FFFC00'  // Snapchat (Yellow) - careful with visibility, maybe darker yellow #F4D03F
    ];

    // Ensure we have enough colors
    const backgroundColors = labels.map((_, i) => colors[i % colors.length]);

    new Chart(ctxP, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: values,
                backgroundColor: backgroundColors,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'right' }
            }
        }
    });
}

function renderDemographicCharts(data) {
    // Veriyi İşle: Yaş Grupları ve Cinsiyet

    // --- Yaş Grubu Grafiği (Bar) ---
    const ageGroups = {};
    data.forEach(item => {
        if (!ageGroups[item.age_range]) ageGroups[item.age_range] = 0;
        ageGroups[item.age_range] += parseFloat(item.spend);
    });

    const ageLabels = Object.keys(ageGroups).sort();
    const ageData = ageLabels.map(label => ageGroups[label]);

    const ctxAge = document.getElementById('ageChart').getContext('2d');
    new Chart(ctxAge, {
        type: 'bar',
        data: {
            labels: ageLabels,
            datasets: [{
                label: 'Harcama (₺)',
                data: ageData,
                backgroundColor: '#8B5CF6',
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // --- Cinsiyet Grafiği (Pie) ---
    const genderGroups = {};
    data.forEach(item => {
        // Skip 'All' if it exists (but we removed it in seeder)
        if (!genderGroups[item.gender]) genderGroups[item.gender] = 0;
        genderGroups[item.gender] += parseFloat(item.spend);
    });

    const gLabels = Object.keys(genderGroups);
    const gData = gLabels.map(l => genderGroups[l]);
    const gColors = gLabels.map(l => l === 'Male' ? '#3B82F6' : (l === 'Female' ? '#EC4899' : '#9CA3AF'));

    const ctxGender = document.getElementById('genderChart').getContext('2d');
    new Chart(ctxGender, {
        type: 'pie',
        data: {
            labels: gLabels.map(l => l === 'Male' ? 'Erkek' : (l === 'Female' ? 'Kadın' : l)),
            datasets: [{
                data: gData,
                backgroundColor: gColors,
                hoverOffset: 4
            }]
        }
    });
}
