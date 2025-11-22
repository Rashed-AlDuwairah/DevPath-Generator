<?php

// Define project root
define('PROJECT_ROOT', dirname(__DIR__));

// Autoloader
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = PROJECT_ROOT . '/src/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) require $file;
});

use App\Models\User;
use App\Services\JSONStorage;
use App\Services\RoadmapGenerator;
use App\Services\TopicRepository;

echo "Starting Verification...\n";

// 1. Test Storage & Repository
$storage = new JSONStorage();
$repo = new TopicRepository();
$topics = $repo->getTopics('PHP Backend', 'Beginner');
if (empty($topics)) {
    echo "[FAIL] Could not load topics.\n";
    exit(1);
}
echo "[PASS] Topics loaded successfully. Count: " . count($topics) . "\n";

// 2. Test User Creation & Roadmap Generation
$user = new User('PHP Backend', 'Beginner', 2, 4);
$generator = new RoadmapGenerator();
$roadmap = $generator->generate($user);

if (count($roadmap->weeks) !== 4) {
    echo "[FAIL] Roadmap generation failed. Expected 4 weeks, got " . count($roadmap->weeks) . "\n";
    exit(1);
}
echo "[PASS] Roadmap generated with 4 weeks.\n";

// 3. Test Saving
$storage->write('test_user.json', $user->toArray());
$storage->write('test_roadmap.json', $roadmap->toArray());

if (!file_exists(PROJECT_ROOT . '/storage/test_user.json') || !file_exists(PROJECT_ROOT . '/storage/test_roadmap.json')) {
    echo "[FAIL] File writing failed.\n";
    exit(1);
}
echo "[PASS] Files saved successfully.\n";

// 4. Test Reading & Updating
$roadmapData = $storage->read('test_roadmap.json');
$roadmapData['weeks'][0]['tasks'][0]['done'] = true;
$storage->write('test_roadmap.json', $roadmapData);

$updatedData = $storage->read('test_roadmap.json');
if ($updatedData['weeks'][0]['tasks'][0]['done'] !== true) {
    echo "[FAIL] Task update failed.\n";
    exit(1);
}
echo "[PASS] Task updated successfully.\n";

// Cleanup
unlink(PROJECT_ROOT . '/storage/test_user.json');
unlink(PROJECT_ROOT . '/storage/test_roadmap.json');

echo "Verification Completed Successfully!\n";
