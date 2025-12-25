<?php

class FunnelController extends Controller
{
    public function index()
    {
        $funnelModel = $this->model('FunnelModel');
        $platformData = $funnelModel->getFunnelData();

        // Calculate Overall Totals for Top Cards
        $totalImpressions = 0;
        $totalClicks = 0;
        $totalAddToCart = 0;
        $totalConversions = 0;
        $totalSpend = 0;

        foreach ($platformData as $p) {
            $totalImpressions += $p['total_impressions'];
            $totalClicks += $p['total_clicks'];
            $totalAddToCart += $p['total_add_to_cart'];
            $totalConversions += $p['total_conversions'];
            $totalSpend += $p['total_spend'];
        }

        $summary = [
            'ctr' => ($totalImpressions > 0) ? ($totalClicks / $totalImpressions) * 100 : 0,
            'cvr' => ($totalClicks > 0) ? ($totalConversions / $totalClicks) * 100 : 0,
            'cpa' => ($totalConversions > 0) ? ($totalSpend / $totalConversions) : 0,
            'roas' => ($totalSpend > 0) ? ($totalConversions * 50 / $totalSpend) : 0, // Mock Revenue logic: 1 Conversion = 50 TL average value
        ];

        $data = [
            'title' => 'Dönüşüm Hunisi Analizi',
            'platforms' => $platformData,
            'totals' => [
                'impressions' => $totalImpressions,
                'clicks' => $totalClicks,
                'add_to_cart' => $totalAddToCart,
                'conversions' => $totalConversions,
                'spend' => $totalSpend
            ],
            'kpi' => $summary
        ];

        $this->view('funnel/index', $data);
    }
}
