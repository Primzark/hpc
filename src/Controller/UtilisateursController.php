<?php
session_start();
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/club_member_required.php';
require_once __DIR__ . '/../Model/model-utilisateur.php';

requireClubMember();

$utilisateurs = Utilisateur::getApprovedMembers();

include_once __DIR__ . '/../View/view_utilisateurs.php';
