<?php
session_start();
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/club_member_required.php';
require_once __DIR__ . '/../Model/model-evenement.php';

header('Content-Type: application/json; charset=utf-8');
requireClubAdmin(true);

$start = isset($_GET['start']) ? trim($_GET['start']) : '';
$end = isset($_GET['end']) ? trim($_GET['end']) : '';

$parseDate = function (string $value): ?DateTime {
    if ($value === '') {
        return null;
    }
    $dt = DateTime::createFromFormat('Y-m-d', $value);
    if (!$dt || $dt->format('Y-m-d') !== $value) {
        return null;
    }
    return $dt;
};

$startDate = $parseDate($start);
$endDate = $parseDate($end);

if (!$startDate || !$endDate) {
    http_response_code(400);
    echo json_encode([
        'error' => 'Format de date invalide.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($startDate > $endDate) {
    [$startDate, $endDate] = [$endDate, $startDate];
}

$events = Evenement::getByDateRange($startDate->format('Y-m-d'), $endDate->format('Y-m-d'));

$payload = array_map(function ($event) {
    return [
        'id' => (int) $event['id_eve'],
        'title' => $event['eve_titre'],
        'date' => $event['eve_date'],
        'time' => $event['eve_heure'],
        'location' => $event['eve_lieu'],
        'type_id' => isset($event['id_type_eve']) ? (int) $event['id_type_eve'] : null,
    ];
}, $events);

echo json_encode([
    'count' => count($payload),
    'events' => $payload,
], JSON_UNESCAPED_UNICODE);
