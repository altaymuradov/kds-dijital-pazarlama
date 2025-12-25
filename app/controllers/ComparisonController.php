<?php

class ComparisonController extends Controller
{
    public function index()
    {
        $model = $this->model('ComparisonModel');
        $platforms = $model->getPlatformAggregates();

        // Process data: Calculate Metrics
        foreach ($platforms as &$p) {
            $p['ctr'] = ($p['total_impressions'] > 0) ? ($p['total_clicks'] / $p['total_impressions']) * 100 : 0;
            $p['cvr'] = ($p['total_clicks'] > 0) ? ($p['total_conversions'] / $p['total_clicks']) * 100 : 0;
            $p['cpa'] = ($p['total_conversions'] > 0) ? ($p['total_spend'] / $p['total_conversions']) : 0;

            // Assume Average Order Value (AOV) = 50 TL for ROAS calculation
            $revenue = $p['total_conversions'] * 50;
            $p['revenue'] = $revenue;
            $p['roas'] = ($p['total_spend'] > 0) ? ($revenue / $p['total_spend']) : 0;

            // Simple Efficiency Score: (ROAS * 0.7) + (CVR * 0.3) - meant to rank "best bang for buck"
            $p['score'] = ($p['roas'] * 0.7) + ($p['cvr'] * 0.3);
        }
        unset($p); // Break reference

        // Sort by Efficiency Score
        usort($platforms, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        $data = [
            'title' => 'Platform Verimlilik Karşılaştırması',
            'platforms' => $platforms
        ];

        $this->view('comparison/index', $data);
    }
}
