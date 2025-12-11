<?php
if (!isset($_GET['url'])) {
    http_response_code(400);
    exit("No image URL provided.");
}

$url = $_GET['url'];

// Try to detect file type
$info = pathinfo($url);
$ext = strtolower($info['extension'] ?? 'jpg');

switch ($ext) {
    case 'png':
        header("Content-Type: image/png");
        break;
    case 'gif':
        header("Content-Type: image/gif");
        break;
    default:
        header("Content-Type: image/jpeg");
}

echo file_get_contents($url);
?>
