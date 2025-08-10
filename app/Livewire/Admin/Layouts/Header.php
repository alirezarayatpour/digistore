<?php

namespace App\Livewire\Admin\Layouts;

use Hekmatinasser\Verta\Verta;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Header extends Component
{
    public function render()
    {
        $verta = new Verta();
        $verta = $verta->format('%d %B %Y');
        $user = Auth::user();

        return view('livewire.admin.layouts.header', compact('verta', 'user'));
    }
}
