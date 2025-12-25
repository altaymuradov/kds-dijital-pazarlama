<?php

require_once __DIR__ . '/../core/Model.php';

class TrendsModel extends Model
{
    public function getDailyTrends($startDate = null, $endDate = null, $platformId = 'all')
    {
        $params = [];
        $sql = "SELECT 
                    dm.date,
                    SUM(dm.spend) as total_spend,
                    SUM(dm.clicks) as total_clicks,
                    SUM(dm.conversions) as total_conversions,
                    SUM(dm.impressions) as total_impressions
                FROM daily_metrics dm
                JOIN ads a ON dm.ad_id = a.id
                JOIN campaigns c ON a.campaign_id = c.id
                WHERE 1=1";

        if ($startDate) {
            $sql .= " AND dm.date >= :start_date";
            $params['start_date'] = $startDate;
        }

        if ($endDate) {
            $sql .= " AND dm.date <= :end_date";
            $params['end_date'] = $endDate;
        }

        if ($platformId !== 'all' && is_numeric($platformId)) {
            $sql .= " AND c.platform_id = :platform_id";
            $params['platform_id'] = $platformId;
        }

        $sql .= " GROUP BY dm.date ORDER BY dm.date ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function detectAnomalies($data)
    {
        if (empty($data))
            return [];

        // Calculate simple statistics (Mean & StdDev) for Conversions
        $conversions = array_column($data, 'total_conversions');
        $count = count($conversions);
        $sum = array_sum($conversions);
        $mean = $sum / $count;

        $variance = 0;
        foreach ($conversions as $val) {
            $variance += pow($val - $mean, 2);
        }
        $stdDev = sqrt($variance / $count);

        $anomalies = [];
        $threshold = 2.0; // 2 Sigma

        foreach ($data as $day) {
            $val = $day['total_conversions'];
            $zScore = ($stdDev > 0) ? ($val - $mean) / $stdDev : 0;

            if (abs($zScore) > $threshold) {
                $type = ($val > $mean) ? 'Spike' : 'Drop';
                $anomalies[] = [
                    'date' => $day['date'],
                    'value' => $val,
                    'type' => $type,
                    'mean' => round($mean, 2),
                    'z_score' => round($zScore, 2)
                ];
            }
        }

        return $anomalies;
    }

    public function getPlatforms()
    {
        $stmt = $this->db->query("SELECT * FROM platforms");
        return $stmt->fetchAll();
    }
}
