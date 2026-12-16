<?php
// db.php — Database connection using MySQLi on WAMP Server

const DB_HOST = 'localhost';
const DB_NAME = 'configwatch';
const DB_USER = 'root';
const DB_PASS = '';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    die('Database connection failed: ' . $e->getMessage());
}