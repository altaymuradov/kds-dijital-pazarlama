<?php

require_once __DIR__ . '/../core/Model.php';

class CampaignsModel extends Model
{
    public function getAllCampaigns()
    {
        $sql = "SELECT 
                    c.*, 
                    p.name as platform_name,
                    ci.name as city_name,
                    d.age_range,
                    d.gender
                FROM campaigns c
                JOIN platforms p ON c.platform_id = p.id
                LEFT JOIN cities ci ON c.city_id = ci.id
                LEFT JOIN demographics d ON c.demographic_id = d.id
                ORDER BY c.created_at DESC";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getCampaignDetails($id)
    {
        // Campaign Info
        $sql = "SELECT 
                    c.*, 
                    p.name as platform_name,
                    ci.name as city_name,
                    d.age_range,
                    d.gender
                FROM campaigns c
                JOIN platforms p ON c.platform_id = p.id
                LEFT JOIN cities ci ON c.city_id = ci.id
                LEFT JOIN demographics d ON c.demographic_id = d.id
                WHERE c.id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $campaign = $stmt->fetch();

        if (!$campaign)
            return null;

        // Daily Metrics History for Chart
        $sqlMetrics = "SELECT 
                        dm.date,
                        SUM(dm.impressions) as impressions,
                        SUM(dm.clicks) as clicks,
                        SUM(dm.spend) as spend,
                        SUM(dm.conversions) as conversions
                       FROM daily_metrics dm
                       JOIN ads a ON dm.ad_id = a.id
                       WHERE a.campaign_id = :id
                       GROUP BY dm.date
                       ORDER BY dm.date ASC";

        $stmtMetrics = $this->db->prepare($sqlMetrics);
        $stmtMetrics->execute(['id' => $id]);
        $history = $stmtMetrics->fetchAll();

        return [
            'info' => $campaign,
            'history' => $history
        ];
    }
}
