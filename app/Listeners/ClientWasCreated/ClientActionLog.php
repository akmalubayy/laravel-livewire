<?php

namespace App\Listeners\ClientWasCreated;

use App\Events\ClientWasCreated;
use App\Models\ActivityLog;
use App\Models\Client;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Auth;

class ClientActionLog
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ClientWasCreated $event): void
    {
        switch ($event->getAction()) {
            case 'create':
                $text = __(':user menambahkan client baru - :client', [
                    'user' => Auth::user()->name,
                    'client' => $event->getClient()->user->name ?? '-',
                ]);
                break;

            default:
                # code...
                break;
        }

        $logActivityInput = array_merge(
            [
                'user_id' => Auth::user()->id,
                'text' => $text,
                'source_type' => Client::class,
                'source_id' => $event->getClient()->id,
                'action' => $event->getAction()
            ]
        );

        ActivityLog::create($logActivityInput);
    }
}
