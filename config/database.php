<?php

const DB_HOST    = '127.0.0.1';
const DB_NAME    = 'todolist';
const DB_USER    = 'root';
const DB_PASS    = '';         
const DB_CHARSET = 'utf8mb4';

/**
 * Retourne l'instance PDO unique.
 *
 * @throws RuntimeException si la connexion échoue
 */
function getPDO(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // exceptions sur erreur SQL
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,                  // vraies requêtes préparées
            ]);
        } catch (PDOException $e) {
            // On ne divulgue pas les détails de connexion à l'utilisateur
            error_log('Connexion BD impossible : ' . $e->getMessage());
            throw new RuntimeException('Connexion à la base de données impossible.');
        }
    }

    return $pdo;
}
