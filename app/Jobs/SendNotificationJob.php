<?php

namespace App\Jobs;

use App\Models\User;
use App\Notifications\GeneralNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

/**
 * Job antrian: broadcast notifikasi ke banyak user sekaligus.
 * Dispatch: SendNotificationJob::dispatch($userIds, 'Judul', 'Pesan', $url);
 */
class SendNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public array $userIds,
        public string $title,
        public string $message,
        public ?string $url = null,
    ) {}

    public function handle(): void
    {
        User::whereIn('id', $this->userIds)->chunk(200, function (Collection $users) {
            foreach ($users as $user) {
                $user->notify(new GeneralNotification($this->title, $this->message, $this->url));
            }
        });
    }
}
