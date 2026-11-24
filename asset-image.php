<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/src/Model/model-trombinoscope.php';

$requestedFile = isset($_GET['file']) ? (string) $_GET['file'] : '';
if ($requestedFile === '' || basename($requestedFile) !== $requestedFile || strpos($requestedFile, "\0") !== false) {
    http_response_code(404);
    exit;
}

$imageDirectory = realpath(__DIR__ . '/asset/img');
$imagePath = realpath(__DIR__ . '/asset/img/' . $requestedFile);
if (!$imageDirectory || !$imagePath || dirname($imagePath) !== $imageDirectory || !is_file($imagePath)) {
    http_response_code(404);
    exit;
}

try {
    $isMemberPhoto = Trombinoscope::isImageUsedByMember($requestedFile);
} catch (Throwable $error) {
    http_response_code(503);
    header('Cache-Control: no-store');
    exit;
}

if ($isMemberPhoto) {
    require_once __DIR__ . '/src/Controller/club_member_required.php';
    if (!currentActiveClubMember()) {
        http_response_code(403);
        header('Cache-Control: private, no-store, max-age=0');
        header('Pragma: no-cache');
        exit;
    }
    header('Cache-Control: private, no-store, max-age=0');
    header('Pragma: no-cache');
    header('Vary: Cookie');
} else {
    header('Cache-Control: public, max-age=86400');
}

$mimeType = function_exists('mime_content_type') ? mime_content_type($imagePath) : false;
if (!$mimeType || strpos($mimeType, 'image/') !== 0) {
    http_response_code(404);
    exit;
}

header('Content-Type: ' . $mimeType);
header('Content-Length: ' . filesize($imagePath));
header('X-Content-Type-Options: nosniff');
header('Content-Disposition: inline; filename="' . addcslashes(basename($imagePath), '"\\') . '"');
readfile($imagePath);
