<?php
$file = __DIR__ . '/data/content.json';
echo "Checking file: $file\n";
if (!file_exists($file)) {
    echo "File does not exist!\n";
    exit(1);
}
$content = file_get_contents($file);
$data = json_decode($content, true);

if ($data === null) {
    echo "JSON Decode Error: " . json_last_error_msg() . "\n";
    echo "Last Error Code: " . json_last_error() . "\n";
} else {
    echo "JSON is VALID.\n";
    echo "Type of menu: " . gettype($data['menu']) . "\n";
}
?>
