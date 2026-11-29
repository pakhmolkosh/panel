<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

/**
 * tasks:generate-recurring — نسخهٔ بعدی وظایف تکرارشوندهٔ انجام‌شده را می‌سازد.
 * از Scheduler اجرا می‌شود: php artisan schedule:run (هر دقیقه در cron لاراگون).
 */
class GenerateRecurringTasks extends Command
{
    protected $signature = 'tasks:generate-recurring';

    protected $description = 'ساخت نسخهٔ بعدی وظایف تکرارشوندهٔ انجام‌شده';

    public function handle(): int
    {
        $now = now(config('app.timezone'));

        $tasks = Task::with(['assignees', 'labels', 'checklistItems'])
            ->where('recurring', '!=', 'none')
            ->where('status', 'done')
            ->whereNotNull('due_date')
            ->whereDate('completed_at', '<', $now->toDateString())
            ->get();

        $created = 0;

        foreach ($tasks as $task) {
            $nextDue = match ($task->recurring) {
                'daily' => $task->due_date->copy()->addDay(),
                'weekly' => $task->due_date->copy()->addWeek(),
                'monthly' => $task->due_date->copy()->addMonth(),
                default => null,
            };

            if (! $nextDue) {
                continue;
            }

            // اگر نسخهٔ بعدی از قبل هست، نساز
            $exists = Task::where('project_id', $task->project_id)
                ->where('title', $task->title)
                ->whereDate('due_date', $nextDue->toDateString())
                ->exists();

            if ($exists) {
                continue;
            }

            $clone = $task->replicate();
            $clone->status = 'todo';
            $clone->recurring = $task->recurring;
            $clone->start_date = $task->start_date?->copy()->addDays(
                $task->start_date ? $task->start_date->diffInDays($task->due_date) : 0
            );
            $clone->due_date = $nextDue;
            $clone->completed_at = null;
            $clone->sort = 0;
            $clone->save();

            $clone->assignees()->sync($task->assignees->pluck('id'));
            $clone->labels()->sync($task->labels->pluck('id'));

            foreach ($task->checklistItems as $item) {
                $clone->checklistItems()->create([
                    'text' => $item->text,
                    'is_done' => false,
                    'sort' => $item->sort,
                ]);
            }

            $created++;
        }

        $this->info("Recurring tasks created: {$created}");

        return self::SUCCESS;
    }
}
