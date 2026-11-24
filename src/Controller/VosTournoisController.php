<?php
session_start();
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/club_member_required.php';
require_once __DIR__ . '/../Model/model-inscription.php';

$member = requireClubMember();

$tournois = Inscription::getUpcomingEventsByUser($member['id_uti']);

include_once __DIR__ . '/../View/view_vos_tournois.php';
