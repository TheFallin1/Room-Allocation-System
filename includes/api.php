<?php
require_once __DIR__ . '/../config/config.php';

/**
 * Perform a cURL request to Supabase REST API
 * 
 * @param string $endpoint The API endpoint (e.g., 'students', 'rooms')
 * @param string $method HTTP Method (GET, POST, PATCH, DELETE)
 * @param array|null $data The payload for POST/PATCH
 * @param array $queryParams Query parameters for GET requests
 * @return array
 */
function supabase_request($endpoint, $method = 'GET', $data = null, $queryParams = []) {
    $url = rtrim(SUPABASE_URL, '/') . '/rest/v1/' . ltrim($endpoint, '/');
    
    // Append query params if provided
    if (!empty($queryParams)) {
        $url .= '?' . http_build_query($queryParams);
    }
    
    $headers = [
        "apikey: " . SUPABASE_API_KEY,
        "Authorization: Bearer " . SUPABASE_API_KEY,
        "Content-Type: application/json",
        "Prefer: return=representation" // Return the inserted/updated record
    ];
    
    $ch = curl_init();
    
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Fix SSL issues
    
    if ($method === 'POST' || $method === 'PATCH') {
        if ($data) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
    }
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    return [
        'status' => $httpCode,
        'data' => json_decode($response, true)
    ];
}
?>
