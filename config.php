<?php
// Load your private local DB settings when present, otherwise use the safe example settings.
$settings = is_file(__DIR__ . '/config.local.php') ? __DIR__ . '/config.local.php' : __DIR__ . '/config.example.php';
require_once $settings;
