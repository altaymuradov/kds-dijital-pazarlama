<?php

class ApiController extends Controller
{

    public function stats()
    {
        header('Content-Type: application/json');

        $statsModel = $this->model('StatsModel');
        $trends = $statsModel->getDailyTrends(30); // 30 days trend

        echo json_encode($trends);
    }
}
