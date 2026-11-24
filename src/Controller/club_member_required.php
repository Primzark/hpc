<?php
require_once __DIR__ . '/../../config.php';
if (!class_exists('Utilisateur', false)) {
    require_once __DIR__ . '/../Model/model-utilisateur.php';
}

/** Check membership against the database on every protected request. */
function currentActiveClubMember(): ?array
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (!isset($_SESSION['user_id']) || !is_numeric($_SESSION['user_id'])) {
        return null;
    }

    $member = Utilisateur::getById((int) $_SESSION['user_id']);
    if (!$member || (int) $member['uti_approved'] !== 1) {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $cookie = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $cookie['path'],
                $cookie['domain'],
                $cookie['secure'],
                $cookie['httponly']
            );
        }

        session_destroy();
        return null;
    }

    $_SESSION['user_admin'] = (int) $member['uti_admin'];
    $_SESSION['user_member'] = 1;

    header('Cache-Control: private, no-store, max-age=0');
    header('Pragma: no-cache');
    header('Vary: Cookie');

    return $member;
}

function requireClubMember(bool $jsonResponse = false): array
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $hadAuthenticatedSession = isset($_SESSION['user_id']);
    $member = currentActiveClubMember();
    if ($member) {
        return $member;
    }

    header('Cache-Control: private, no-store, max-age=0');
    header('Pragma: no-cache');

    if ($jsonResponse) {
        http_response_code($hadAuthenticatedSession ? 403 : 401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'error' => $hadAuthenticatedSession
                ? 'Accès réservé aux membres actifs du club.'
                : 'Authentification requise.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if (!$hadAuthenticatedSession) {
        header('Location: /connexion');
        exit;
    }

    http_response_code(403);
    echo 'Accès réservé aux membres actifs du club.';
    exit;
}

function requireClubAdmin(bool $jsonResponse = false): array
{
    $member = requireClubMember($jsonResponse);
    if ((int) $member['uti_admin'] === 1) {
        return $member;
    }

    header('Cache-Control: private, no-store, max-age=0');
    header('Pragma: no-cache');

    if ($jsonResponse) {
        http_response_code(403);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'Accès réservé aux administrateurs.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    http_response_code(403);
    echo 'Accès réservé aux administrateurs.';
    exit;
}
