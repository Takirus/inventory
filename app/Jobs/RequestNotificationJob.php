<?php

namespace App\Jobs;

use App\Mail\RequestNotification;
use App\Models\Request as RequestModel;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class RequestNotificationJob implements ShouldQueue
{
    use Queueable;

    public $request;
    public $action;
    public $role;
    public $user;

    /**
     * Create a new job instance.
     */
    public function __construct(RequestModel $request, string $action, User $user)
    {
        $this->request = $request;
        $this->action = $action;
        if($user->hasRole('admin')){
            $this->role = 'admin';
        } elseif($user->hasRole('user')){
            $this->role = 'user';
        }
        else $this->role = 'engineer';
        $this->user = $user;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->user->email)
            ->send(new RequestNotification($this->request, $this->action, $this->user));
    }
}
