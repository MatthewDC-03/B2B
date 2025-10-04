<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserApproved
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public User $user;
    public string $companyId;

    /**
     * Create a new event instance.
     */
    public function __construct(User $user, string $companyId)
    {
        $this->user = $user;
        $this->companyId = $companyId;
    }
}
