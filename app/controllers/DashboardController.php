<?php

class DashboardController extends Controller
{

    public function index()
    {
        $statsModel = $this->model('StatsModel');

        $data = [
            'summary' => $statsModel->getSummaryStats(),
            'platformStats' => $statsModel->getPlatformPerformance(),
            'title' => 'Digital Marketing Dashboard'
        ];

        $this->view('dashboard/index', $data);
    }

    public function getMapData()
    {
        header('Content-Type: application/json');
        $statsModel = $this->model('StatsModel');
        echo json_encode($statsModel->getCityPerformance());
        exit;
    }

    public function getDemographicData()
    {
        header('Content-Type: application/json');
        $statsModel = $this->model('StatsModel');
        echo json_encode($statsModel->getDemographicStats());
        exit;
    }

    public function getPlatformData()
    {
        header('Content-Type: application/json');
        $statsModel = $this->model('StatsModel');
        echo json_encode($statsModel->getPlatformStats());
        exit;
    }

    public function getChartData()
    {
        header('Content-Type: application/json');
        $statsModel = $this->model('StatsModel');
        echo json_encode($statsModel->getDailyTrends());
        exit;
    }
}
