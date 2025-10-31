<?php
$token = '7~F6QNYxXhyaE9h3VfxEMAFthhZQAa87E4t83FLFTBZKe7rUZaVzf3PvmaJLVzNwur';
$api_url = 'https://canvas.instructure.com/api/v1';

$ch = curl_init($api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $token"
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "<h3>Code HTTP : $http_code</h3>";
echo "<h4>Réponse :</h4>";
echo "<pre>" . htmlspecialchars($response) . "</pre>";