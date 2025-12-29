<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Database configuration (example with MySQL)
$host = 'localhost';
$dbname = 'iptv_player';
$username = 'root';
$password = '';

// Try to connect to database, fallback to hardcoded data
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Fetch channels from database
    $stmt = $pdo->query("SELECT * FROM channels WHERE status = 'active' ORDER BY name");
    $channels = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // If no channels found in database, use hardcoded data
    if (empty($channels)) {
        throw new Exception('No channels in database');
    }
    
    echo json_encode($channels);
    
} catch(Exception $e) {
    // Return hardcoded data if database connection fails or no data found
    $channels = [
        [
            'id' => 1,
            'name' => 'News Channel',
            'logo' => 'https://via.placeholder.com/100x60/007bff/ffffff?text=News',
            'category' => 'news',
            'url' => 'https://example.com/stream1.m3u8',
            'description' => '24/7 News Coverage',
            'status' => 'active'
        ],
        [
            'id' => 2,
            'name' => 'Sports Channel',
            'logo' => 'https://via.placeholder.com/100x60/28a745/ffffff?text=Sports',
            'category' => 'sports',
            'url' => 'https://example.com/stream2.m3u8',
            'description' => 'Live Sports Events',
            'status' => 'active'
        ],
        [
            'id' => 3,
            'name' => 'Movie Channel',
            'logo' => 'https://via.placeholder.com/100x60/dc3545/ffffff?text=Movies',
            'category' => 'movies',
            'url' => 'https://example.com/stream3.m3u8',
            'description' => 'Latest Movies',
            'status' => 'active'
        ],
        [
            'id' => 4,
            'name' => 'Entertainment',
            'logo' => 'https://via.placeholder.com/100x60/ffc107/000000?text=Entertain',
            'category' => 'entertainment',
            'url' => 'https://example.com/stream4.m3u8',
            'description' => 'TV Shows & Series',
            'status' => 'active'
        ]
    ];
    
    echo json_encode($channels);
}
?>