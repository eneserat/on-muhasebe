<?php
/**
 * Genel Konfigürasyon Dosyası
 */

// Hata raporlama (production'da kapatılmalı)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Zaman dilimi
date_default_timezone_set('Europe/Istanbul');

// Session başlat
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Base URL
define('BASE_URL', 'http://localhost/on-muhasebe/');
define('BASE_PATH', __DIR__ . '/../');

// Veritabanı bağlantısını dahil et
require_once __DIR__ . '/database.php';

// Helper fonksiyonları dahil et
require_once __DIR__ . '/../includes/functions.php';

