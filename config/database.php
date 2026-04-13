<?php
function getDBConnection(): PDO
{
    $host    = 'localhost';
    $dbname  = 'leboncoin';  // ← adapter si besoin
    $user    = 'root';
    $pass    = '';           // ← adapter si besoin
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        return new PDO($dsn, $user, $pass, $options);
    } catch (PDOException $e) {
        error_log('Erreur PDO : ' . $e->getMessage());
        die('Erreur de connexion à la base de données.');
    }
}