<?php
/**
 * Database Connection
 * Reads credentials from .env via the config loader.
 */
require_once __DIR__ . '/../config/env.php';

$db_host     = env('DB_HOST', 'localhost');
$db_user     = env('DB_USER', 'root');
$db_pass     = env('DB_PASS', '');
$db_database = env('DB_NAME', 'petdb');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $con = mysqli_connect($db_host, $db_user, $db_pass, $db_database);
    mysqli_set_charset($con, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    die("Connection failed due to a database error. Please try again later.");
}
