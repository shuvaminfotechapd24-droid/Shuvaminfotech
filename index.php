<?php
require_once 'config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IPTV Player</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .channel-card {
            transition: transform 0.3s;
            cursor: pointer;
        }
        .channel-card:hover {
            transform: translateY(-5px);
        }
        .live-badge {
            position: absolute;
            top: 10px;
            right: 10px;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container mt-4">
        <div class="row mb-4">
            <div class="col-md-8">
                <h1><i class="fas fa-tv"></i> IPTV Player</h1>
                <p class="text-muted">Stream your favorite channels</p>
            </div>
            <div class="col-md-4">
                <div class="input-group">
                    <input type="text" id="searchInput" class="form-control" placeholder="Search channels...">
                    <button class="btn btn-primary" id="searchBtn">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Categories Filter -->
        <div class="row mb-3" id="categoryFilter">
            <div class="col">
                <button class="btn btn-outline-primary btn-sm me-2 category-btn active" data-category="all">All</button>
                <button class="btn btn-outline-primary btn-sm me-2 category-btn" data-category="news">News</button>
                <button class="btn btn-outline-primary btn-sm me-2 category-btn" data-category="sports">Sports</button>
                <button class="btn btn-outline-primary btn-sm me-2 category-btn" data-category="entertainment">Entertainment</button>
                <button class="btn btn-outline-primary btn-sm me-2 category-btn" data-category="movies">Movies</button>
            </div>
        </div>
        
        <!-- Channels Grid -->
        <div class="row" id="channelsContainer">
            <!-- Channels will be loaded here via JavaScript -->
        </div>
        
        <!-- Player Modal -->
        <div class="modal fade" id="playerModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="channelTitle">Channel Name</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="ratio ratio-16x9">
                            <video id="videoPlayer" controls crossorigin="anonymous">
                                <source src="" type="application/x-mpegURL">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                        <div class="mt-3" id="channelInfo">
                            <!-- Channel info will be displayed here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>
    <script src="assets/js/player.js"></script>
</body>
</html>