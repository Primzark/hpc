<?php
session_start();
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/club_member_required.php';
require_once __DIR__ . '/../Model/model-evenement.php';
require_once __DIR__ . '/../Model/model-inscription.php';

$member = requireClubMember();

if (!isset($_GET['event']) || !is_numeric($_GET['event'])) {
    header('Location: /');
    exit;
}

$eventId = (int) $_GET['event'];
$evenement = Evenement::getById($eventId);
$participantCount = Inscription::countByEvent($eventId);

if (!$evenement) {
    header('Location: /');
    exit;
}

$event_id = $eventId;

$userId = (int) $member['id_uti'];
$isRegistered = Inscription::dejaInscrit($event_id, $userId);

include __DIR__ . '/../View/view_rejoindre_evenement.php';

