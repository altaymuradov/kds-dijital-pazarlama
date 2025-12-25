<?php

require_once __DIR__ . '/../core/Model.php';

class StatsModel extends Model
{

    public function getSummaryStats()
    {
        // Aggregated totals from campaigns table (already updated via triggers)
        // This is much faster than summing up the daily_metrics table every time
        $sql = "SELECT 
                    SUM(total_impressions) as total_impressions, 
                    SUM(total_spend) as total_spend,
                    (SELECT SUM(clicks) FROM daily_metrics) as total_clicks,
                    (SELECT SUM(conversions) FROM daily_metrics) as total_conversions
                FROM campaigns WHERE status = 'active'";

        $stmt = $this->db->query($sql);
        return $stmt->fetch();
    }

    public function getDailyTrends($days = 7)
    {
        // Last 7 days metrics for chart
        $sql = "SELECT 
                    date,
                    SUM(impressions) as impressions,
                    SUM(clicks) as clicks,
                    SUM(spend) as spend
                FROM daily_metrics
                WHERE date >= date(now()) - INTERVAL ? DAY
                GROUP BY date
                ORDER BY date ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$days]);
        return $stmt->fetchAll();
    }

    public function getPlatformPerformance()
    {
        $sql = "SELECT 
                    p.name as platform,
                    SUM(c.total_spend) as spend,
                    SUM(c.total_impressions) as impressions
                FROM platforms p
                JOIN campaigns c ON p.id = c.platform_id
                GROUP BY p.name";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    public function getCityPerformance()
    {
        $sql = "SELECT 
                    ci.name,
                    ci.plate_code,
                    SUM(c.total_spend) as spend,
                    SUM(c.total_impressions) as impressions
                FROM cities ci
                JOIN campaigns c ON ci.id = c.city_id
                GROUP BY ci.id, ci.name, ci.plate_code";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getDemographicStats()
    {
        $sql = "SELECT 
                    d.age_range,
                    d.gender,
                    SUM(c.total_spend) as spend,
                    SUM(c.total_impressions) as impressions
                FROM demographics d
                JOIN campaigns c ON d.id = c.demographic_id
                GROUP BY d.age_range, d.gender
                ORDER BY d.age_range ASC";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getPlatformStats()
    {
        $sql = "SELECT 
                    p.name, 
                    SUM(c.total_spend) as spend
                FROM platforms p
                JOIN campaigns c ON p.id = c.platform_id
                GROUP BY p.name
                ORDER BY spend DESC";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
