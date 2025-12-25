<?php

class TrendsController extends Controller
{
    public function index()
    {
        $trendsModel = $this->model('TrendsModel');

        // Filter Logic
        $platformId = $_GET['platform_id'] ?? 'all';
        $startDate = $_GET['start_date'] ?? date('Y-m-d', strtotime('-30 days'));
        $endDate = $_GET['end_date'] ?? date('Y-m-d');

        // Fetch Data
        $dailyData = $trendsModel->getDailyTrends($startDate, $endDate, $platformId);
        $platforms = $trendsModel->getPlatforms();
        $anomalies = $trendsModel->detectAnomalies($dailyData);

        // Moving Average Calculation (7-day simple)
        $movingAverages = [];
        $window = 7;
        for ($i = 0; $i < count($dailyData); $i++) {
            $sum = 0;
            $count = 0;
            for ($j = max(0, $i - $window + 1); $j <= $i; $j++) {
                $sum += $dailyData[$j]['total_conversions'];
                $count++;
            }
            $movingAverages[] = ($count > 0) ? $sum / $count : 0;
        }

        $data = [
            'title' => 'Zaman Bazlı Performans Trendleri',
            'dailyData' => $dailyData,
            'movingAverages' => $movingAverages,
            'anomalies' => $anomalies,
            'platforms' => $platforms,
            'filters' => [
                'platform_id' => $platformId,
                'start_date' => $startDate,
                'end_date' => $endDate
            ]
        ];

        $this->view('trends/index', $data);
    }
}
