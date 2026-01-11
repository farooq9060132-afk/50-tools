<?php
// ads.php
// Purpose: Ad Placement Management System

// Configuration for ad placement
$ad_config = [
    'google_adsense_client' => 'ca-pub-XXXXXXXXXX', // Replace with your client ID
    'google_adsense_slot_top' => 'XXXXXXXXXX',      // Replace with your ad slot
    'google_adsense_slot_bottom' => 'XXXXXXXXXX',   // Replace with your ad slot
    'google_adsense_slot_sidebar' => 'XXXXXXXXXX',  // Replace with your ad slot
    'enable_ads' => true, // Set to false to disable all ads
    'ad_frequency' => 5,  // Show ad every Nth element in lists
];

// Function to display top ad
function showTopAd() {
    global $ad_config;
    
    if (!$ad_config['enable_ads']) {
        return '';
    }
    
    return '
    <div class="ad-container ad-top">
        <div class="ad-label">Sponsored</div>
        <div class="ad-content">
            <!-- Google AdSense Top Ad -->
            <div class="google-adsense-ad">
                <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' . $ad_config['google_adsense_client'] . '"
                     crossorigin="anonymous"></script>
                <!-- Top Banner Ad -->
                <ins class="adsbygoogle"
                     style="display:block"
                     data-ad-client="' . $ad_config['google_adsense_client'] . '"
                     data-ad-slot="' . $ad_config['google_adsense_slot_top'] . '"
                     data-ad-format="auto"
                     data-full-width-responsive="true"></ins>
                <script>
                     (adsbygoogle = window.adsbygoogle || []).push({});
                </script>
            </div>
        </div>
    </div>';
}

// Function to display bottom ad
function showBottomAd() {
    global $ad_config;
    
    if (!$ad_config['enable_ads']) {
        return '';
    }
    
    return '
    <div class="ad-container ad-bottom">
        <div class="ad-label">Sponsored</div>
        <div class="ad-content">
            <!-- Google AdSense Bottom Ad -->
            <div class="google-adsense-ad">
                <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' . $ad_config['google_adsense_client'] . '"
                     crossorigin="anonymous"></script>
                <!-- Bottom Banner Ad -->
                <ins class="adsbygoogle"
                     style="display:block"
                     data-ad-client="' . $ad_config['google_adsense_client'] . '"
                     data-ad-slot="' . $ad_config['google_adsense_slot_bottom'] . '"
                     data-ad-format="auto"
                     data-full-width-responsive="true"></ins>
                <script>
                     (adsbygoogle = window.adsbygoogle || []).push({});
                </script>
            </div>
        </div>
    </div>';
}

// Function to display sidebar ad
function showSidebarAd() {
    global $ad_config;
    
    if (!$ad_config['enable_ads']) {
        return '';
    }
    
    return '
    <div class="ad-container ad-sidebar">
        <div class="ad-label">Sponsored</div>
        <div class="ad-content">
            <!-- Google AdSense Sidebar Ad -->
            <div class="google-adsense-ad">
                <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' . $ad_config['google_adsense_client'] . '"
                     crossorigin="anonymous"></script>
                <!-- Square Ad -->
                <ins class="adsbygoogle"
                     style="display:block"
                     data-ad-client="' . $ad_config['google_adsense_client'] . '"
                     data-ad-slot="' . $ad_config['google_adsense_slot_sidebar'] . '"
                     data-ad-format="rectangle"
                     data-full-width-responsive="true"></ins>
                <script>
                     (adsbygoogle = window.adsbygoogle || []).push({});
                </script>
            </div>
        </div>
    </div>';
}

// Function to display ad in content (for lists/articles)
function showInContentAd($position = 1) {
    global $ad_config;
    
    if (!$ad_config['enable_ads'] || $position % $ad_config['ad_frequency'] !== 0) {
        return '';
    }
    
    return '
    <div class="ad-container ad-in-content">
        <div class="ad-label">Sponsored</div>
        <div class="ad-content">
            <!-- In-Content Ad -->
            <div class="google-adsense-ad">
                <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' . $ad_config['google_adsense_client'] . '"
                     crossorigin="anonymous"></script>
                <!-- In-Content Ad -->
                <ins class="adsbygoogle"
                     style="display:block"
                     data-ad-client="' . $ad_config['google_adsense_client'] . '"
                     data-ad-slot="' . $ad_config['google_adsense_slot_bottom'] . '"
                     data-ad-format="auto"
                     data-full-width-responsive="true"></ins>
                <script>
                     (adsbygoogle = window.adsbygoogle || []).push({});
                </script>
            </div>
        </div>
    </div>';
}

// CSS for ad styling
function getAdStyles() {
    return '
    <style>
        .ad-container {
            margin: 20px 0;
            padding: 15px;
            border-radius: 12px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            position: relative;
            overflow: hidden;
        }
        
        .ad-container::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: #94A3B8;
        }
        
        .ad-label {
            position: absolute;
            top: -10px;
            left: 20px;
            background: #94A3B8;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            z-index: 2;
        }
        
        .ad-content {
            padding-top: 15px;
        }
        
        .ad-top, .ad-bottom {
            text-align: center;
        }
        
        .ad-sidebar {
            margin: 15px 0;
        }
        
        .ad-in-content {
            text-align: center;
            margin: 30px 0;
        }
        
        .google-adsense-ad {
            margin: 10px 0;
        }
    </style>';
}

// Function to enable/disable ads
function toggleAds($enable) {
    global $ad_config;
    $ad_config['enable_ads'] = $enable;
}

// Output ad styles in header
echo getAdStyles();
?>