<?php

namespace App\Livewire\Home\Pages;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.home.pages.index')->layout('layouts.home');
    }
}
