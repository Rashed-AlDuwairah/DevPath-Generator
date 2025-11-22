<?php

namespace App\Services;

use App\Models\User;
use App\Models\Roadmap;
use App\Models\Week;
use App\Models\Task;

class RoadmapGenerator
{
    private TopicRepository $topicRepo;

    public function __construct()
    {
        $this->topicRepo = new TopicRepository();
    }

    public function generate(User $user): Roadmap
    {
        $topics = $this->topicRepo->getTopics($user->goal, $user->level);
        $totalTopics = count($topics);
        
        if ($totalTopics === 0) {
            return new Roadmap([]);
        }

        // Calculate distribution
        $weeksCount = $user->durationWeeks;
        $topicsPerWeek = ceil($totalTopics / $weeksCount);
        
        $weeks = [];
        $currentTopicIndex = 0;

        for ($i = 1; $i <= $weeksCount; $i++) {
            $weekTasks = [];
            $weekFocus = "Week $i Focus"; // Placeholder, could be derived

            for ($j = 0; $j < $topicsPerWeek; $j++) {
                if ($currentTopicIndex < $totalTopics) {
                    $topicTitle = $topics[$currentTopicIndex];
                    // Simple logic to estimate hours based on user input, or just default
                    $estimatedHours = 2; 
                    
                    $weekTasks[] = new Task($topicTitle, "Learn about $topicTitle", false, $estimatedHours);
                    $currentTopicIndex++;
                }
            }

            if (!empty($weekTasks)) {
                // Determine focus from first task if generic
                $weekFocus = $weekTasks[0]->title . " & more";
                $weeks[] = new Week($i, $weekTasks, $weekFocus);
            } else {
                // If we run out of topics, maybe add a practice week
                $weeks[] = new Week($i, [new Task("Practice & Review", "Review previous concepts", false, $user->hoursPerDay)], "Review");
            }
        }

        return new Roadmap($weeks);
    }
}
