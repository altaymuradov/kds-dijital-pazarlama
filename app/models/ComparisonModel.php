<?php

require_once __DIR__ . '/../core/Model.php';

class ComparisonModel extends Model
{
    public function getPlatformAggregates()
    {
        $sql = "SELECT 
                    p.id,
                    p.name as platform_name,
                    SUM(dm.spend) as total_spend,
                    SUM(dm.impressions) as total_impressions,
                    SUM(dm.clicks) as total_clicks,
                    SUM(dm.conversions) as total_conversions
                FROM daily_metrics dm
                JOIN ads a ON dm.ad_id = a.id
                JOIN campaigns c ON a.campaign_id = c.id
                JOIN platforms p ON c.platform_id = p.id
                GROUP BY p.id, p.name
                ORDER BY total_spend DESC";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}
