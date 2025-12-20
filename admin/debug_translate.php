<?php
// Debug script for Google Translation API
require_once 'config.php';
require_once 'oauth-config.php';

header('Content-Type: text/plain');

echo "Debug Translation API from Server\n";
echo "=================================\n";

// 1. Check Configuration
echo "Checking Configuration:\n";
if (defined('GOOGLE_API_KEY')) {
    echo "[OK] GOOGLE_API_KEY is defined.\n";
    $keyLength = strlen(GOOGLE_API_KEY);
    echo "     Key length: " . $keyLength . " chars\n";
    echo "     Key prefix: " . substr(GOOGLE_API_KEY, 0, 5) . "...\n";
} else {
    echo "[FAIL] GOOGLE_API_KEY is NOT defined.\n";
    exit;
}

// 2. Test cURL availability
echo "\nChecking cURL:\n";
if (function_exists('curl_init')) {
    echo "[OK] cURL is available.\n";
} else {
    echo "[FAIL] cURL is NOT available.\n";
    exit;
}

// 3. Test API Call
echo "\nTesting API Call (Translating 'Bonjour' to 'en')...\n";
$text = 'Bonjour le monde';
$url = 'https://translation.googleapis.com/language/translate/v2?key=' . GOOGLE_API_KEY;
$data = [
    'q' => $text,
    'target' => 'en',
    'source' => 'fr',
    'format' => 'text'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Disable SSL for debug
curl_setopt($ch, CURLOPT_VERBOSE, true);

$verbose = fopen('php://temp', 'w+');
curl_setopt($ch, CURLOPT_STDERR, $verbose);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
if ($response === false) {
    $curlError = curl_error($ch);
}
curl_close($ch);

echo "HTTP Code: " . $httpCode . "\n";

if ($httpCode === 200) {
    echo "[SUCCESS] Response Received:\n";
    echo $response . "\n";
    $json = json_decode($response, true);
    if (isset($json['data']['translations'][0]['translatedText'])) {
        echo "Translated: " . $json['data']['translations'][0]['translatedText'] . "\n";
    }
} else {
    echo "[FAIL] Error Response:\n";
    echo $response . "\n";
    if (isset($curlError)) {
        echo "cURL Error: " . $curlError . "\n";
    }
}

// Rewind and output verbose info
echo "\n--- cURL Verbose Output ---\n";
rewind($verbose);
$verboseLog = stream_get_contents($verbose);
echo $verboseLog;
?>
