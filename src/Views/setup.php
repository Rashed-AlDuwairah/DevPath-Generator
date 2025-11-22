<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-slate-800/50 rounded-2xl border border-slate-700/50 p-8 sm:p-12">
        <div class="mb-10 text-center">
            <h2 class="text-3xl font-bold text-white">Configure Your DevPath</h2>
            <p class="mt-2 text-slate-400">Customize your learning path parameters.</p>
        </div>

        <form action="/setup" method="POST" class="space-y-8">
            <!-- Goal Selection -->
            <div>
                <label for="goal" class="block text-sm font-medium text-slate-300 mb-2">Learning Goal</label>
                <select id="goal" name="goal" required class="block w-full rounded-lg border-0 bg-slate-900/50 py-3 px-4 text-slate-100 shadow-sm ring-1 ring-inset ring-slate-700 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 transition">
                    <option value="" disabled selected>Select a technology...</option>
                    <?php foreach ($goals as $g): ?>
                        <option value="<?php echo htmlspecialchars($g); ?>"><?php echo htmlspecialchars($g); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Level Selection -->
            <div>
                <label for="level" class="block text-sm font-medium text-slate-300 mb-2">Current Level</label>
                <div class="grid grid-cols-3 gap-4">
                    <label class="cursor-pointer">
                        <input type="radio" name="level" value="Beginner" class="peer sr-only" required>
                        <div class="rounded-lg border border-slate-700 bg-slate-900/50 p-4 text-center hover:bg-slate-800 peer-checked:border-indigo-500 peer-checked:bg-indigo-500/10 peer-checked:text-indigo-400 transition">
                            <div class="font-semibold">Beginner</div>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="level" value="Intermediate" class="peer sr-only">
                        <div class="rounded-lg border border-slate-700 bg-slate-900/50 p-4 text-center hover:bg-slate-800 peer-checked:border-indigo-500 peer-checked:bg-indigo-500/10 peer-checked:text-indigo-400 transition">
                            <div class="font-semibold">Intermediate</div>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="level" value="Advanced" class="peer sr-only">
                        <div class="rounded-lg border border-slate-700 bg-slate-900/50 p-4 text-center hover:bg-slate-800 peer-checked:border-indigo-500 peer-checked:bg-indigo-500/10 peer-checked:text-indigo-400 transition">
                            <div class="font-semibold">Advanced</div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Hours & Duration -->
            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2">
                <div>
                    <label for="hours" class="block text-sm font-medium text-slate-300 mb-2">Hours per Day</label>
                    <input type="number" name="hours" id="hours" min="1" max="12" value="2" class="block w-full rounded-lg border-0 bg-slate-900/50 py-3 px-4 text-slate-100 shadow-sm ring-1 ring-inset ring-slate-700 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 transition">
                </div>
                <div>
                    <label for="duration" class="block text-sm font-medium text-slate-300 mb-2">Duration (Weeks)</label>
                    <select id="duration" name="duration" class="block w-full rounded-lg border-0 bg-slate-900/50 py-3 px-4 text-slate-100 shadow-sm ring-1 ring-inset ring-slate-700 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6 transition">
                        <option value="4">4 Weeks (Sprint)</option>
                        <option value="8" selected>8 Weeks (Standard)</option>
                        <option value="12">12 Weeks (Deep Dive)</option>
                    </select>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full rounded-full bg-indigo-500 px-3.5 py-3.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500 transition-all">
                    Generate Roadmap
                </button>
            </div>
        </form>
    </div>
</div>
