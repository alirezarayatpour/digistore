<?php

namespace App\Livewire\Home\Profile;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Models\Financial;

class Index extends Component
{
    public function render()
    {
        $user = Auth::user();
        $financial = Financial::where('vendor_id', $user->id)->where('status', 'unpaid')->pluck('price')->sum();

        return view('livewire.home.profile.index', compact('user', 'financial'))->layout('layouts.home');
    }

    public function logout($id)
    {
        Auth::logout();
        return to_route('home');
    }
}
