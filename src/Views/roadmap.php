<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Header & Progress -->
    <div class="mb-12">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-white">Your Roadmap</h1>
                <p class="text-slate-400 mt-1">
                    Goal: <span class="text-indigo-400"><?php echo htmlspecialchars($user->goal); ?></span> 
                    <span class="mx-2">•</span> 
                    Level: <span class="text-indigo-400"><?php echo htmlspecialchars($user->level); ?></span>
                </p>
            </div>
            <div class="mt-4 sm:mt-0">
                <form action="/roadmap" method="POST" onsubmit="return confirm('Are you sure? This will reset your progress.');">
                    <input type="hidden" name="action" value="regenerate">
                    <button type="submit" class="text-sm text-slate-500 hover:text-indigo-400 transition flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                        Regenerate
                    </button>
                </form>
            </div>
        </div>

        <!-- Progress Bar -->
        <div class="bg-slate-800 rounded-full h-4 overflow-hidden border border-slate-700">
            <div class="bg-indigo-500 h-full transition-all duration-500 ease-out" style="width: <?php echo $progress; ?>%"></div>
        </div>
        <div class="flex justify-between mt-2 text-xs text-slate-500 font-medium">
            <span>Start</span>
            <span><?php echo $progress; ?>% Completed</span>
            <span>Mastery</span>
        </div>
    </div>

    <!-- Weeks -->
    <div class="space-y-8">
        <?php foreach ($roadmap->weeks as $weekIndex => $week): ?>
            <div class="bg-slate-800/30 rounded-2xl border border-slate-700/50 overflow-hidden">
                <div class="px-6 py-4 bg-slate-800/50 border-b border-slate-700/50 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-white">Week <?php echo $week->number; ?></h3>
                    <span class="text-xs font-medium px-2.5 py-0.5 rounded bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">
                        <?php echo htmlspecialchars($week->focus); ?>
                    </span>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <?php foreach ($week->tasks as $taskIndex => $task): ?>
                            <div class="flex items-start group">
                                <div class="flex items-center h-6">
                                    <input type="checkbox" 
                                           onchange="updateTask(<?php echo $weekIndex + 1; ?>, <?php echo $taskIndex; ?>, this.checked)"
                                           <?php echo $task->done ? 'checked' : ''; ?>
                                           class="h-5 w-5 rounded border-slate-600 bg-slate-700 text-indigo-500 focus:ring-indigo-500 focus:ring-offset-slate-900 cursor-pointer transition">
                                </div>
                                <div class="ml-4 flex-1">
                                    <label class="font-medium text-slate-200 group-hover:text-white transition <?php echo $task->done ? 'line-through text-slate-500' : ''; ?>">
                                        <?php echo htmlspecialchars($task->title); ?>
                                    </label>
                                    <?php if (!empty($task->description)): ?>
                                        <p class="text-sm text-slate-500 mt-1"><?php echo htmlspecialchars($task->description); ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="ml-4">
                                    <span class="inline-flex items-center rounded-md bg-slate-700/50 px-2 py-1 text-xs font-medium text-slate-400 ring-1 ring-inset ring-slate-600/20">
                                        <?php echo $task->estimatedHours; ?>h
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
function updateTask(week, task, isDone) {
    const formData = new FormData();
    formData.append('action', 'update_task');
    formData.append('week', week);
    formData.append('task', task);
    formData.append('done', isDone ? '1' : '0');

    fetch('/roadmap', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Optional: Update progress bar dynamically or just reload
            window.location.reload(); 
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>
