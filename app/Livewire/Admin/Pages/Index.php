<?php

namespace App\Livewire\Admin\Pages;

use Livewire\Component;
use App\Models\Admin\Log;

class Index extends Component
{
    public Log $log;
    public $readyToload = false;

    public function loadLog()
    {
        $this->readyToload = true;
    }

    public function render()
    {
        $logs = $this->readyToload ? Log::latest()->take(5)->get() : [];

        return view('livewire.admin.home.index', compact('logs'));
    }
}
