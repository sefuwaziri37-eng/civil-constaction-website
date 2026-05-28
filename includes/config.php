<?php
/**
 * Central configuration file.
 * Update these constants to match your local XAMPP MySQL settings.
 */
declare(strict_types=1);

const DB_HOST = 'localhost';
const DB_NAME = 'student_management';
const DB_USER = 'root';
const DB_PASS = '';
const APP_NAME = 'Student Management System';
const ADMIN_EMAIL_FROM = 'no-reply@student-management.local';

// Store uploaded student images in this relative directory.
const UPLOAD_DIR = __DIR__ . '/../uploads/students/';
const UPLOAD_URL = 'uploads/students/';
const REPORT_DIR = __DIR__ . '/../reports/';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Create and reuse a PDO connection with safe error handling.
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    return $pdo;
}

/**
 * Escape output before printing user-controlled data in HTML.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
