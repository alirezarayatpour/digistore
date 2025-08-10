<?php

namespace App\Livewire\Admin\Settings\Footer;

use Livewire\Component;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\Admin\Settings\Footer;

class Index extends Component
{
    use AuthorizesRequests;

    public function render()
    {
        $this->authorize('settings-footer', Footer::class);
        return view('livewire.admin.settings.footer.index');
    }
}
