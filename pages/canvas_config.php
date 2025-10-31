<?php
$canvas_base_url = "https://canvas.instructure.com/"; 
$canvas_token = "7~F6QNYxXhyaE9h3VfxEMAFthhZQAa87E4t83FLFTBZKe7rUZaVzf3PvmaJLVzNwur"; 

// Pour les requêtes cURL
function canvas_api_post($endpoint, $data) {
    global $canvas_base_url, $canvas_token;

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $canvas_base_url . $endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $canvas_token",
        "Content-Type: application/x-www-form-urlencoded"
    ]);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    return [$response, $http_code];
}

// Requête GET
function canvas_api_get($endpoint) {
    global $canvas_base_url, $canvas_token;

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $canvas_base_url . $endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $canvas_token"
    ]);
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return [$response, $http_code];
}
?>
