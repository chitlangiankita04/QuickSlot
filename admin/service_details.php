<?php
include "../dp.php"; 
session_start();

if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

$type = isset($_GET['type']) ? $_GET['type'] : 'Wedding';

$packages = [
    'Wedding' => ['price' => '₹49,999', 'time' => '12 Hours', 'icon' => 'mdi-camera-party-mode', 'desc' => 'Full Day Coverage, Cinematic Video & Luxury Album.'],
    'Portrait' => ['price' => '₹4,999', 'time' => '2 Hours', 'icon' => 'mdi-account-star', 'desc' => 'Individual Focus with 20 High-Res Edited Photos.'],
    'Fashion' => ['price' => '₹14,999', 'time' => '5 Hours', 'icon' => 'mdi-hanger', 'desc' => 'Style Guidance, Concept Shoot & High-end Retouching.'],
    'Editorial' => ['price' => '₹24,999', 'time' => '8 Hours', 'icon' => 'mdi-book-open-page-variant', 'desc' => 'Magazine Grade Photography & Commercial Usage Rights.']
];

$current = isset($packages[$type]) ? $packages[$type] : $packages['Wedding'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?php echo $type; ?> Package | Admin</title>
    <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        /* Modern Glass Look */
        .service-card {
            border: none;
            border-radius: 20px;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            overflow: hidden;
            transition: 0.3s;
        }
        .service-header {
            background: #a5b37c; /* Tera favorite green */
            padding: 40px;
            color: white;
        }
        .price-text {
            font-size: 3.5rem;
            font-weight: 900;
            color: #a5b37c;
            margin: 20px 0;
        }
        .info-pill {
            background: #f8f9fa;
            border: 1px solid #eee;
            padding: 10px 25px;
            border-radius: 50px;
            color: #666;
            font-weight: 600;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="container-scroller">
        <?php include "navbar.php"; ?>
        <div class="container-fluid page-body-wrapper">
            <?php include "sidebar.php"; ?>
            
            <div class="main-panel">
                <div class="content-wrapper">
                    
                    <div class="row">
                        <div class="col-lg-7 mx-auto grid-margin">
                            <div class="card service-card">
                                <div class="service-header text-center">
                                    <div style="background: rgba(255,255,255,0.2); width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                                        <i class="mdi <?php echo $current['icon']; ?>" style="font-size: 40px;"></i>
                                    </div>
                                    <h2 class="mb-0 text-white"><?php echo $type; ?> Photography</h2>
                                </div>

                                <div class="card-body text-center p-5">
                                    <p class="text-muted" style="font-size: 1.1rem; max-width: 80%; margin: 0 auto;">
                                        <?php echo $current['desc']; ?>
                                    </p>
                                    
                                    <h1 class="price-text"><?php echo $current['price']; ?></h1>
                                    
                                    <div class="mb-4">
                                        <div class="info-pill">
                                            <i class="mdi mdi-clock-fast text-success mr-2"></i> 
                                            Session Time: <?php echo $current['time']; ?>
                                        </div>
                                    </div>

                                    <hr style="opacity: 0.1;">
                                    <small class="text-muted">Prices are inclusive of standard editing and GST.</small>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</body>
</html>