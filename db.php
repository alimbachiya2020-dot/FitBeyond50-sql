<?php

//this file connects the app to its MySQL database
//every page includes this file and calls getDatabaseConnection() to run its SQL


require_once __DIR__ . '/config.php'; //gets DB settings and other constants

//returns one PDO connection to the database
//static means the connection is made once and reused

function getDatabaseConnection(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
//to connect it together.
        try {
// where database is, its name , and utf8mb4 so all characters are stored right
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $pdo = new PDO($dsn, DB_USER, DB_PASSWORD, [
//any SQL error throws exception instead of failing with no response
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
//rows come back with column names as keys
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        } catch (PDOException $e) {
//if MySQL isn't running, the technical error is logged for me and user sees friendly message instead
            die('Database connection failed: ' . $e->getMessage());
        }
    }

    return $pdo;
}
?>
