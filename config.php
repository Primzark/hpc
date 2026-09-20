<?php
define('DB_HOST', 'sql3.cluster1.easy-hebergement.net'); // exemple
define('DB_NAME', 'harfleurpokerc');  // le nom que tu as donné
define('DB_USER', 'harfleurpokerc');
define('DB_PASS', 'wC7t4O3s4c3ytIpPYkIA');

// Configuration de Google reCAPTCHA v2
// Remplacez ces clés d'exemple par vos propres clés site et secrète
define('RECAPTCHA_SITE_KEY', '6LfHSWsrAAAAAM2CWcvUV2W4psnR2B7Ct8cP9rhE');
define('RECAPTCHA_SECRET_KEY', '6LfHSWsrAAAAAFrZ9oXAepgD4FnTnfitEIBo-vzN');

// Configuration SMTP. En production, les identifiants sont chargés depuis
// config.local.php, qui n'est jamais versionné. Les anciennes clés
// AGENDA_SMTP_* restent acceptées afin que le compte dédié existant serve
// aussi aux emails d'inscription et de réinitialisation de mot de passe.
$smtpConfig = [];
$smtpConfigPath = __DIR__ . '/config.local.php';
if (is_readable($smtpConfigPath)) {
    $loadedSmtpConfig = require $smtpConfigPath;
    if (is_array($loadedSmtpConfig)) {
        $smtpConfig = $loadedSmtpConfig;
    }
}

define('SMTP_HOST', $smtpConfig['SMTP_HOST'] ?? $smtpConfig['AGENDA_SMTP_HOST'] ?? 'smtp.sfr.fr');
define('SMTP_PORT', (int) ($smtpConfig['SMTP_PORT'] ?? $smtpConfig['AGENDA_SMTP_PORT'] ?? 465));
define('SMTP_USER', $smtpConfig['SMTP_USER'] ?? $smtpConfig['AGENDA_SMTP_USER'] ?? 'patrick.piednoel@sfr.fr');
define('SMTP_PASS', $smtpConfig['SMTP_PASS'] ?? $smtpConfig['AGENDA_SMTP_PASS'] ?? 'Partylite76700!');

define('AGENDA_SMTP_HOST', $smtpConfig['AGENDA_SMTP_HOST'] ?? SMTP_HOST);
define('AGENDA_SMTP_PORT', (int) ($smtpConfig['AGENDA_SMTP_PORT'] ?? SMTP_PORT));
define('AGENDA_SMTP_USER', $smtpConfig['AGENDA_SMTP_USER'] ?? SMTP_USER);
define('AGENDA_SMTP_PASS', $smtpConfig['AGENDA_SMTP_PASS'] ?? SMTP_PASS);

unset($smtpConfig, $smtpConfigPath, $loadedSmtpConfig);

// Liste des emails administrateurs recevant les validations d'inscriptions
// Kader et Patrick
define('ADMIN_EMAILS', [
    'sourisopc76@gmail.com',
    'patrick.piednoel@sfr.fr',
]);

// Chemin de base pour créer les URLs absolues
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
define('BASE_PATH', $base == '/' ? '' : $base);
