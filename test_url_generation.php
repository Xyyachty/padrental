<?php
// Test what site_url() generates
require 'vendor/autoload.php';

// Bootstrap CodeIgniter
$pathsConfig = 'app/Config/Paths.php';
require realpath($pathsConfig) ?: $pathsConfig;

$paths = new Config\Paths();
$bootstrap = rtrim($paths->systemDirectory, '\\/ ') . '/bootstrap.php';
require realpath($bootstrap) ?: $bootstrap;

$app = Config\Services::codeigniter();
$app->initialize();

echo "========================================\n";
echo "URL GENERATION TEST\n";
echo "========================================\n\n";

echo "base_url(): " . base_url() . "\n";
echo "site_url(): " . site_url() . "\n";
echo "site_url('staff'): " . site_url('staff') . "\n";
echo "site_url('staff/get-access-logs'): " . site_url('staff/get-access-logs') . "\n\n";

// Check App config
$appConfig = config('App');
echo "App Config:\n";
echo "  baseURL: " . $appConfig->baseURL . "\n";
echo "  indexPage: " . $appConfig->indexPage . "\n";
