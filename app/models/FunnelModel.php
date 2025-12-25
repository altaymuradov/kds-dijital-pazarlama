<?php

require_once __DIR__ . '/../core/Model.php';

class FunnelModel extends Model
{
    public function getFunnelData()
    {
        // Aggregate totals by platform
        $sql = "SELECT 
                    p.name as platform_name,
                    SUM(dm.impressions) as total_impressions,
                    SUM(dm.clicks) as total_clicks,
                    SUM(dm.add_to_cart) as total_add_to_cart,
                    SUM(dm.conversions) as total_conversions,
                    SUM(dm.spend) as total_spend
                FROM daily_metrics dm
                JOIN ads a ON dm.ad_id = a.id
                JOIN campaigns c ON a.campaign_id = c.id
                JOIN platforms p ON c.platform_id = p.id
                GROUP BY p.name";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}
