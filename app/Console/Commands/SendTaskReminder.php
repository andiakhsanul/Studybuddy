<?php

namespace App\Console\Commands;

use App\Models\Tugas;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendTaskReminder extends Command
{
    protected $signature = 'send:task-reminder';
    protected $description = 'Send task reminders to users with tasks due within 5 minutes.';

    public function handle(): int
    {
        $now = Carbon::now();
        $windowEnd = $now->copy()->addMinutes(5);

        $tasks = Tugas::with('users')
            ->where('STATUS', 0)
            ->whereNull('reminded_at')
            ->whereBetween('TENGGAT_WAKTU', [$now, $windowEnd])
            ->get();

        foreach ($tasks as $task) {
            $user = $task->users;

            if (!$user || empty($user->EMAIL)) {
                continue;
            }

            $subject = 'Task Reminder - StudyBuddy';
            $message = "Hi {$user->NAMA}, tugas '{$task->DESK_TUGAS}' akan jatuh tempo dalam 5 menit ({$task->TENGGAT_WAKTU}).";

            try {
                Mail::raw($message, function ($email) use ($user, $subject) {
                    $email->to($user->EMAIL)->subject($subject);
                });

                $task->update(['reminded_at' => Carbon::now()]);
                $this->info("Task reminder sent to {$user->NAMA}");
            } catch (\Throwable $e) {
                Log::error('Failed to send task reminder', [
                    'tugas_id' => $task->id,
                    'user_id' => $user->id,
                    'exception' => $e,
                ]);
            }
        }

        return self::SUCCESS;
    }
}
