<?php

function seedData($db)
{
    // 0. Seed Helper Tables

    // Placements
    // Platform IDs: 1=FB, 2=Insta, 3=Google, 4=LinkedIn, 5=TikTok, 6=X, 7=Pinterest, 8=Snapchat
    $placementsData = [
        // Facebook
        [1, 'Facebook Feed', 'image'],
        [1, 'Facebook Stories', 'story'],
        [1, 'Facebook Marketplace', 'image'],
        [1, 'Facebook Video Feeds', 'video'],
        [1, 'Facebook Right Column', 'image'],
        [1, 'Messenger Inbox', 'image'],
        // Instagram
        [2, 'Instagram Feed', 'image'],
        [2, 'Instagram Stories', 'story'],
        [2, 'Instagram Reels', 'video'],
        [2, 'Instagram Explore', 'image'],
        [2, 'Instagram Shop', 'image'],
        // Google
        [3, 'Google Search', 'text'],
        [3, 'Google Display Network', 'image'],
        [3, 'Google Shopping', 'image'],
        [3, 'YouTube Shorts', 'video'],
        [3, 'YouTube In-Stream', 'video'],
        [3, 'YouTube Bumper Ads', 'video'],
        // LinkedIn
        [4, 'LinkedIn Feed', 'image'],
        [4, 'LinkedIn Messaging', 'text'],
        [4, 'LinkedIn Right Rail', 'image'],
        // TikTok
        [5, 'TikTok Feed', 'video'],
        [5, 'TikTok Spark Ads', 'video'],
        // X (Twitter)
        [6, 'X Timeline', 'image'],
        [6, 'X Trends', 'text'],
        // Pinterest
        [7, 'Pinterest Feed', 'image'],
        // Snapchat
        [8, 'Snapchat Story', 'video']
    ];
    $placementIds = [];
    foreach ($placementsData as $p) {
        $stmt = $db->prepare("INSERT INTO placements (platform_id, name, type) VALUES (?, ?, ?)");
        $stmt->execute($p);
        $placementIds[] = $db->lastInsertId();
    }

    // Cities (Turkish Iller)
    $cities = [
        ['Istanbul', 34],
        ['Ankara', 6],
        ['Izmir', 35],
        ['Bursa', 16],
        ['Antalya', 7],
        ['Adana', 1],
        ['Konya', 42],
        ['Gaziantep', 27],
        ['Mersin', 33],
        ['Kayseri', 38],
        ['Eskisehir', 26],
        ['Trabzon', 61]
    ];
    $cityIds = [];
    foreach ($cities as $c) {
        $stmt = $db->prepare("INSERT INTO cities (name, plate_code) VALUES (?, ?)");
        $stmt->execute($c);
        $cityIds[] = $db->lastInsertId();
    }

    // Demographics (Strict Male/Female, No 'All')
    $demographics = [
        ['18-24', 'Male'],
        ['25-34', 'Male'],
        ['35-44', 'Male'],
        ['45-54', 'Male'],
        ['55+', 'Male'],
        ['18-24', 'Female'],
        ['25-34', 'Female'],
        ['35-44', 'Female'],
        ['45-54', 'Female'],
        ['55+', 'Female']
    ];
    $demoIds = [];
    foreach ($demographics as $d) {
        $stmt = $db->prepare("INSERT INTO demographics (age_range, gender) VALUES (?, ?)");
        $stmt->execute($d);
        $demoIds[] = $db->lastInsertId();
    }

    // 1. Create Campaigns (More Data & New Platforms)
    $platforms = [1, 2, 3, 4, 5, 6, 7, 8]; // Extended platform IDs
    $campaignPrefixes = ['Yaz', 'Kış', 'Okula Dönüş', 'Black Friday', 'Yılbaşı', 'Bahar Fırsatları', 'Marka Bilinirliği', 'Potansiyel Müşteri', 'Viral', 'Lansman'];
    $campaignSuffixes = ['Kampanyası', 'İndirimi', 'Özel', 'Boost', 'V2', '2025', 'Mega'];

    $campaignIds = [];

    // Generate ~40 campaigns
    for ($i = 0; $i < 40; $i++) {
        $name = $campaignPrefixes[array_rand($campaignPrefixes)] . ' ' . $campaignSuffixes[array_rand($campaignSuffixes)] . ' #' . ($i + 1);
        $platform = $platforms[array_rand($platforms)];
        $cityId = $cityIds[array_rand($cityIds)];
        $demoId = $demoIds[array_rand($demoIds)];
        $budget = rand(5000, 100000);

        // Random start date within last 6 months
        $start_ts = strtotime("-" . rand(1, 180) . " days");
        $start_date = date('Y-m-d', $start_ts);
        // Random end date 
        $end_date = date('Y-m-d', strtotime($start_date . " + " . rand(10, 60) . " days"));

        $stmt = $db->prepare("INSERT INTO campaigns (platform_id, city_id, demographic_id, name, budget, start_date, end_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$platform, $cityId, $demoId, $name, $budget, $start_date, $end_date]);
        $campaignIds[] = $db->lastInsertId();
    }

    // 2. Create Ads and Daily Metrics
    foreach ($campaignIds as $campaignId) {
        $numAds = rand(3, 8); // More ads per campaign
        for ($i = 0; $i < $numAds; $i++) {
            $placementId = $placementIds[array_rand($placementIds)];

            $stmt = $db->prepare("INSERT INTO ads (campaign_id, placement_id, name, type) VALUES (?, ?, ?, 'image')");
            $stmt->execute([$campaignId, $placementId, "Ad #$i"]);
            $adId = $db->lastInsertId();

            // Create metrics for the campaign duration
            // Just simulate last 60 days to keep it simple but dense
            for ($d = 0; $d < 60; $d++) {
                $date = date('Y-m-d', strtotime("-$d days"));

                // Simulate realistic random metrics
                $impressions = rand(500, 15000);
                $ctr = rand(5, 30) / 1000; // 0.5% to 3%
                $clicks = floor($impressions * $ctr);

                // Funnel Logic
                $atc_rate = rand(10, 40) / 100;
                $add_to_cart = floor($clicks * $atc_rate);

                $conversion_rate = rand(20, 60) / 100;
                $conversions = floor($add_to_cart * $conversion_rate);

                $cpc = rand(20, 150) / 100;
                $spend = $clicks * $cpc;

                $stmtM = $db->prepare("INSERT INTO daily_metrics (ad_id, date, impressions, clicks, add_to_cart, spend, conversions) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmtM->execute([$adId, $date, $impressions, $clicks, $add_to_cart, $spend, $conversions]);
            }
        }
    }
}
