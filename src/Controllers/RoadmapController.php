<?php

namespace App\Controllers;

use App\Models\Roadmap;
use App\Models\User;
use App\Services\JSONStorage;
use App\Services\RoadmapGenerator;

class RoadmapController extends BaseController
{
    private JSONStorage $storage;

    public function __construct()
    {
        $this->storage = new JSONStorage();
    }

    public function index()
    {
        $roadmapData = $this->storage->read('roadmap.json');
        $userData = $this->storage->read('user.json');

        if (empty($roadmapData)) {
            $this->redirect('/setup');
            return;
        }

        $roadmap = Roadmap::fromArray($roadmapData);
        $user = User::fromArray($userData);

        // Calculate progress
        $totalTasks = 0;
        $completedTasks = 0;
        foreach ($roadmap->weeks as $week) {
            foreach ($week->tasks as $task) {
                $totalTasks++;
                if ($task->done) {
                    $completedTasks++;
                }
            }
        }
        $progress = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;

        $this->render('roadmap', [
            'roadmap' => $roadmap,
            'user' => $user,
            'progress' => $progress
        ]);
    }

    public function updateTask()
    {
        $weekIndex = (int)($_POST['week'] ?? 0) - 1; // 1-based in UI
        $taskIndex = (int)($_POST['task'] ?? 0);
        $done = isset($_POST['done']) && $_POST['done'] === '1';

        $roadmapData = $this->storage->read('roadmap.json');
        if (!empty($roadmapData) && isset($roadmapData['weeks'][$weekIndex]['tasks'][$taskIndex])) {
            $roadmapData['weeks'][$weekIndex]['tasks'][$taskIndex]['done'] = $done;
            $this->storage->write('roadmap.json', $roadmapData);
        }

        // If AJAX, return JSON, else redirect
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            echo json_encode(['success' => true]);
            exit;
        }

        $this->redirect('/roadmap');
    }

    public function regenerate()
    {
        $userData = $this->storage->read('user.json');
        if (empty($userData)) {
            $this->redirect('/setup');
            return;
        }

        $user = User::fromArray($userData);
        $generator = new RoadmapGenerator();
        $roadmap = $generator->generate($user);
        $this->storage->write('roadmap.json', $roadmap->toArray());

        $this->redirect('/roadmap');
    }
}
