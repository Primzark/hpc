<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/src/Model/model-evenement.php';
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
    $isEventImage = Evenement::isImageUsedByEvent($requestedFile);
} catch (Throwable $error) {
    http_response_code(503);
    header('Cache-Control: no-store');
    exit;
}

$publicStaticImages = [
    'Harfleur_poker_logo.png',
    'Logo_Texapoker2021_COULEUR(1).png',
    'Winamax.png',
    'auto-ecole.jpeg',
    'bandeau du club final.png',
    'bandeau_du_club.png',
    'cavalbrod.jpg',
    'confo.png',
    'dfds.png',
    'golf_bevilliers.jpg',
    'jetonnerie et complète PS.jpg',
    'logo-pasino-havre.png',
    'namur_casino.png',
];

$looksLikeLegacyMemberPhoto = preg_match('/^(cropped-|IMG_|trombi_)/i', $requestedFile) === 1;
$requiresMembership = $isMemberPhoto
    || $looksLikeLegacyMemberPhoto
    || (!$isEventImage && !in_array($requestedFile, $publicStaticImages, true));

if ($requiresMembership) {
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
