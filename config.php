<?php
/**
 * Configuration - Application de gestion des cours Keyce
 */

define('KEYCE_SITE_NAME', 'Keyce - Gestion des cours');
define('KEYCE_BASE_PATH', __DIR__);
define('KEYCE_DATA_PATH', KEYCE_BASE_PATH . '/data');
define('KEYCE_DB_FILE', KEYCE_DATA_PATH . '/keyce.db');

// Créer le dossier data s'il n'existe pas
if (!is_dir(KEYCE_DATA_PATH)) {
    mkdir(KEYCE_DATA_PATH, 0755, true);
}

// Fuseau et erreurs (désactiver en prod)
date_default_timezone_set('Africa/Douala');
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
