<?php
/**
 * Connexion PDO SQLite et initialisation du schéma
 */

require_once __DIR__ . '/../config.php';

$pdo = null;

function getDb(): PDO
{
    global $pdo;
    if ($pdo === null) {
        $pdo = new PDO(
            'sqlite:' . KEYCE_DB_FILE,
            null,
            null,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
        $pdo->exec('PRAGMA foreign_keys = ON');
        initSchema($pdo);
    }
    return $pdo;
}

function initSchema(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS utilisateurs (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            email TEXT UNIQUE NOT NULL,
            mot_de_passe TEXT NOT NULL,
            nom TEXT NOT NULL,
            role TEXT NOT NULL DEFAULT 'formateur',
            created_at TEXT DEFAULT CURRENT_TIMESTAMP
        )
    ");
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS formateurs (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nom TEXT NOT NULL,
            email TEXT NOT NULL,
            telephone TEXT,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP
        )
    ");
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS cours (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            code TEXT NOT NULL UNIQUE,
            intitule TEXT NOT NULL,
            formateur_id INTEGER,
            nombre_heures INTEGER NOT NULL DEFAULT 0,
            description TEXT,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (formateur_id) REFERENCES formateurs(id)
        )
    ");

    // Utilisateur admin par défaut (mot de passe: admin123)
    $stmt = $pdo->query("SELECT COUNT(*) FROM utilisateurs");
    if ((int) $stmt->fetchColumn() === 0) {
        $hash = password_hash('admin123', PASSWORD_DEFAULT);
        $ins = $pdo->prepare("INSERT INTO utilisateurs (email, mot_de_passe, nom, role) VALUES (?, ?, ?, 'admin')");
        $ins->execute(['admin@keyce-it.fr', $hash, 'Administrateur Keyce']);
    }
}
