<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="card">
    <div class="header" style="justify-content: space-between; margin-bottom: 0;">
        <h2 class="card-title" style="font-size: 1.25rem; color: #111827;">Tüm Kampanyalar</h2>
    </div>
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
            <thead>
                <tr style="text-align: left; background-color: #F9FAFB;">
                    <th style="padding: 1rem;">Kampanya Adı</th>
                    <th style="padding: 1rem;">Platform</th>
                    <th style="padding: 1rem;">Şehir / Hedef</th>
                    <th style="padding: 1rem;">Bütçe</th>
                    <th style="padding: 1rem;">Harcama</th>
                    <th style="padding: 1rem;">Durum</th>
                    <th style="padding: 1rem;">İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['campaigns'] as $campaign): ?>
                    <tr style="border-bottom: 1px solid #E5E7EB; transition: background-color 0.2s;">
                        <td style="padding: 1rem; font-weight: 500; color: #111827;">
                            <?= htmlspecialchars($campaign['name']) ?>
                        </td>
                        <td style="padding: 1rem;">
                            <span
                                style="background: #EFF6FF; color: #1D4ED8; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">
                                <?= htmlspecialchars($campaign['platform_name']) ?>
                            </span>
                        </td>
                        <td style="padding: 1rem; color: #6B7280;">
                            <?= htmlspecialchars($campaign['city_name'] ?? 'Genel') ?>
                            <br>
                            <small><?= htmlspecialchars(($campaign['age_range'] ?? '') . ' ' . ($campaign['gender'] === 'All' ? 'Hepsi' : ($campaign['gender'] === 'Male' ? 'Erkek' : 'Kadın'))) ?></small>
                        </td>
                        <td style="padding: 1rem; font-weight: 600;"><?= number_format($campaign['budget'], 2) ?> ₺</td>
                        <td style="padding: 1rem;"><?= number_format($campaign['total_spend'], 2) ?> ₺</td>
                        <td style="padding: 1rem;">
                            <?php
                            $statusColor = match ($campaign['status']) {
                                'active' => '#10B981', // Green
                                'paused' => '#F59E0B', // Yellow
                                'completed' => '#6B7280', // Gray
                                default => '#3B82F6'
                            };
                            $statusLabel = match ($campaign['status']) {
                                'active' => 'Aktif',
                                'paused' => 'Durduruldu',
                                'completed' => 'Tamamlandı',
                                default => $campaign['status']
                            };
                            ?>
                            <div style="display: flex; align-items: center;">
                                <span
                                    style="display: inline-block; width: 0.5rem; height: 0.5rem; border-radius: 50%; background-color: <?= $statusColor ?>; margin-right: 0.5rem;"></span>
                                <?= $statusLabel ?>
                            </div>
                        </td>
                        <td style="padding: 1rem;">
                            <a href="/?url=campaigns/show/<?= $campaign['id'] ?>"
                                style="color: #3B82F6; text-decoration: none; font-weight: 500; hover: underline;">Detaylar
                                &rarr;</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>