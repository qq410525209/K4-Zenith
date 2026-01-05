<?php
/**
 * K4-Zenith Year-End Report - API Endpoint
 * 
 * Fetches player statistics from the database
 */

header('Content-Type: application/json; charset=utf-8');

// Load configuration
if (!file_exists(__DIR__ . '/config.php')) {
    http_response_code(500);
    echo json_encode([
        'error' => true,
        'message' => 'Configuration file not found. Please copy config.example.php to config.php and configure it.'
    ]);
    exit;
}

$config = require __DIR__ . '/config.php';

// Handle CORS if enabled
if ($config['cors_enabled']) {
    header("Access-Control-Allow-Origin: " . $config['cors_origin']);
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type");
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        exit(0);
    }
}

// Get Steam64ID from request
$steamId = $_GET['steam_id'] ?? $_POST['steam_id'] ?? null;

if (!$steamId) {
    http_response_code(400);
    echo json_encode([
        'error' => true,
        'message' => 'Steam64ID is required'
    ]);
    exit;
}

// Validate Steam64ID format
if (!preg_match('/^765\d{14}$/', $steamId)) {
    http_response_code(400);
    echo json_encode([
        'error' => true,
        'message' => 'Invalid Steam64ID format'
    ]);
    exit;
}

try {
    // Connect to database
    $dsn = sprintf(
        "mysql:host=%s;port=%d;dbname=%s;charset=%s",
        $config['database']['host'],
        $config['database']['port'],
        $config['database']['database'],
        $config['database']['charset']
    );
    
    $pdo = new PDO($dsn, $config['database']['username'], $config['database']['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
    
    // Initialize response data
    $response = [
        'error' => false,
        'steam_id' => $steamId,
        'report_year' => $config['report_year'],
        'player_info' => null,
        'global_stats' => null,
        'map_stats' => [],
        'weapon_stats' => [],
        'top_weapons' => [],
        'generated_at' => date('Y-m-d H:i:s')
    ];
    
    // Fetch player basic info from player_settings
    $stmt = $pdo->prepare("
        SELECT name, last_online 
        FROM zenith_player_settings 
        WHERE steam_id = :steam_id 
        LIMIT 1
    ");
    $stmt->execute(['steam_id' => $steamId]);
    $response['player_info'] = $stmt->fetch();
    
    if (!$response['player_info']) {
        http_response_code(404);
        echo json_encode([
            'error' => true,
            'message' => 'Player not found in database'
        ]);
        exit;
    }
    
    // Fetch global stats from player_storage
    $stmt = $pdo->prepare("
        SELECT * 
        FROM zenith_player_storage 
        WHERE steam_id = :steam_id
    ");
    $stmt->execute(['steam_id' => $steamId]);
    $storageData = $stmt->fetchAll();
    
    // Convert storage data to associative array
    $globalStats = [];
    foreach ($storageData as $row) {
        $key = $row['key'] ?? null;
        $value = $row['value'] ?? 0;
        if ($key) {
            $globalStats[$key] = is_numeric($value) ? (int)$value : $value;
        }
    }
    $response['global_stats'] = $globalStats;
    
    // Calculate derived stats
    $kills = $globalStats['Kills'] ?? 0;
    $deaths = $globalStats['Deaths'] ?? 0;
    $assists = $globalStats['Assists'] ?? 0;
    $shoots = $globalStats['Shoots'] ?? 0;
    $hitsGiven = $globalStats['HitsGiven'] ?? 0;
    $rounds = $globalStats['RoundsOverall'] ?? 0;
    
    $response['calculated_stats'] = [
        'kd_ratio' => $deaths > 0 ? round($kills / $deaths, 2) : $kills,
        'kda_ratio' => $deaths > 0 ? round(($kills + $assists) / $deaths, 2) : ($kills + $assists),
        'accuracy' => $shoots > 0 ? round(($hitsGiven / $shoots) * 100, 2) : 0,
        'kpr' => $rounds > 0 ? round($kills / $rounds, 2) : 0,
        'headshot_percentage' => $kills > 0 ? round((($globalStats['Headshots'] ?? 0) / $kills) * 100, 2) : 0
    ];
    
    // Fetch map statistics
    $stmt = $pdo->prepare("
        SELECT * 
        FROM zenith_map_stats 
        WHERE steam_id = :steam_id 
        ORDER BY kills DESC
    ");
    $stmt->execute(['steam_id' => $steamId]);
    $response['map_stats'] = $stmt->fetchAll();
    
    // Fetch weapon statistics
    $stmt = $pdo->prepare("
        SELECT * 
        FROM zenith_weapon_stats 
        WHERE steam_id = :steam_id 
        ORDER BY kills DESC
    ");
    $stmt->execute(['steam_id' => $steamId]);
    $response['weapon_stats'] = $stmt->fetchAll();
    
    // Get top 5 weapons by kills
    $response['top_weapons'] = array_slice($response['weapon_stats'], 0, 5);
    
    // Calculate totals and rankings
    $response['totals'] = [
        'total_maps_played' => count($response['map_stats']),
        'total_weapons_used' => count($response['weapon_stats']),
        'favorite_map' => $response['map_stats'][0]['map_name'] ?? 'N/A',
        'favorite_weapon' => $response['weapon_stats'][0]['weapon'] ?? 'N/A'
    ];
    
    // Output response
    echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'error' => true,
        'message' => 'Database error: ' . ($config['debug'] ? $e->getMessage() : 'Unable to fetch data')
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => true,
        'message' => 'Server error: ' . ($config['debug'] ? $e->getMessage() : 'An error occurred')
    ]);
}
