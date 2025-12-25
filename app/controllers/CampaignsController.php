<?php

class CampaignsController extends Controller
{
    public function index()
    {
        $campaignsModel = $this->model('CampaignsModel');
        $campaigns = $campaignsModel->getAllCampaigns();

        $data = [
            'title' => 'Tüm Kampanyalar',
            'campaigns' => $campaigns
        ];

        $this->view('campaigns/index', $data);
    }

    public function show($id = null)
    {
        if (!$id) {
            header("Location: /campaigns");
            exit;
        }

        $campaignsModel = $this->model('CampaignsModel');
        $details = $campaignsModel->getCampaignDetails($id);

        if (!$details) {
            echo "Kampanya bulunamadı.";
            exit;
        }

        $data = [
            'title' => $details['info']['name'] . ' - Detaylar',
            'campaign' => $details['info'],
            'history' => $details['history']
        ];

        $this->view('campaigns/show', $data);
    }
}
