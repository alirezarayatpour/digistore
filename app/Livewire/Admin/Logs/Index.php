<?php

namespace App\Livewire\Admin\Logs;

use Livewire\Component;
use App\Models\Admin\Log;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\WithPagination;

class Index extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public Log $log;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';

    public function mount()
    {
        $this->log = new Log;
    }

    public function loadLog()
    {
        $this->readyToload = true;
    }

    public function render()
    {
        $this->authorize('logs', Log::class);
        $logs = $this->readyToload ? Log::where('description', 'like', '%'.$this->search.'%')->latest()->paginate(15) : [];

        return view('livewire.admin.logs.index', compact('logs'));
    }
}
