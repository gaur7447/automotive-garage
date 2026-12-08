<?php
// Copy this file to config.local.php and set the MySQL credentials for this computer.
if (session_status() === PHP_SESSION_NONE) session_start();
const DB_HOST='localhost', DB_NAME='automotive_garage', DB_USER='root', DB_PASS='';
function db(): PDO { static $pdo; if (!$pdo) $pdo=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]); return $pdo; }
function e($v): string { return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8'); }
function logged_in(): bool { return !empty($_SESSION['user_id']); }
function require_login(): void { if(!logged_in()){header('Location: login.php?next=booking.php');exit;} }
function current_user(): ?array { if(!logged_in())return null; $q=db()->prepare('SELECT id,name,email,phone FROM users WHERE id=?');$q->execute([$_SESSION['user_id']]);return $q->fetch()?:null; }
function csrf_token(): string { return $_SESSION['csrf']??=bin2hex(random_bytes(32)); }
function verify_csrf(): void { if(!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')){http_response_code(419);exit('Session expired. Refresh and try again.');} }
