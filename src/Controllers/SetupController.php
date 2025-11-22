<?php

namespace App\Controllers;

use App\Models\User;
use App\Services\JSONStorage;
use App\Services\RoadmapGenerator;
use App\Services\TopicRepository;

class SetupController extends BaseController
{
    private JSONStorage $storage;
    private TopicRepository $topicRepo;

    public function __construct()
    {
        $this->storage = new JSONStorage();
        $this->topicRepo = new TopicRepository();
    }

    public function index()
    {
        $goals = $this->topicRepo->getAllGoals();
        // We can pass the first goal's levels as default, or handle via JS. 
        // For simplicity, let's pass all structure to view to handle with JS.
        $topicsData = $this->storage->read('topics.json');
        
        $this->render('setup', [
            'goals' => $goals,
            'topicsData' => $topicsData
        ]);
    }

    public function store()
    {
        $goal = $_POST['goal'] ?? '';
        $level = $_POST['level'] ?? '';
        $hours = (int)($_POST['hours'] ?? 1);
        $duration = (int)($_POST['duration'] ?? 4);

        if (empty($goal) || empty($level)) {
            // Handle error - for now just redirect back
            $this->redirect('/setup');
            return;
        }

        $user = new User($goal, $level, $hours, $duration);
        $this->storage->write('user.json', $user->toArray());

        $generator = new RoadmapGenerator();
        $roadmap = $generator->generate($user);
        $this->storage->write('roadmap.json', $roadmap->toArray());

        $this->redirect('/roadmap');
    }
}
