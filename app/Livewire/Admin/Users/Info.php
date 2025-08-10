<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use Livewire\Component;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Info extends Component
{
    use AuthorizesRequests;

    public User $user;

    public function render()
    {
        $this->authorize('users-info', User::class);
        $user = $this->user;

        return view('livewire.admin.users.info', compact('user'));
    }
}
