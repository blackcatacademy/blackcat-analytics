<?php

declare(strict_types=1);

require __DIR__ . '/../src/autoload.php';

use BlackCat\Analytics\AnalyticsManager;
use BlackCat\Analytics\Config\AnalyticsConfig;

$config = AnalyticsConfig::fromFile(__DIR__ . '/../config/example.analytics.php');
$manager = AnalyticsManager::boot($config);

$manager->record(['event' => 'test.event', 'tenant' => 't1']);
$events = $manager->events();
assert(isset($events[0]['event']));

$logFile = rtrim($config->storageDir(), DIRECTORY_SEPARATOR) . '/events.ndjson';
assert(is_file($logFile));

echo "Analytics smoke test ok\n";
