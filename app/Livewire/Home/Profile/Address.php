<?php

namespace App\Livewire\Home\Profile;

use App\Models\Address as Addr;
use App\Models\Province;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Financial;

class Address extends Component
{
    public function render()
    {
        $user = Auth::user();
        $provinces = Province::all();
        $addreses = Addr::where('user_id', $user->id)->get();
        $financial = Financial::where('vendor_id', $user->id)->where('status', 'unpaid')->pluck('price')->sum();

        return view('livewire.home.profile.address', compact('user', 'provinces', 'addreses', 'financial'))->layout('layouts.home');
    }

    public function logout($id)
    {
        Auth::logout();
        return to_route('home');
    }
}
