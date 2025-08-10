<?php

namespace App\Livewire\Admin\Settings\Footer;

use Livewire\Component;
use App\Models\Admin\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Settings\Footer;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Namad extends Component
{
    use AuthorizesRequests;

    public $enamad, $linkApp1, $imageApp1, $linkApp2, $imageApp2, $linkApp3, $imageApp3, $linkApp4, $imageApp4;

    public Footer $footer;

    public function __construct()
    {
        $footer = DB::connection('mysql-settings')->table('footers')->first();

        $this->enamad      = $footer->enamad;
        $this->linkApp1    = $footer->linkApp1;
        $this->imageApp1   = $footer->imageApp1;
        $this->linkApp2    = $footer->linkApp2;
        $this->imageApp2   = $footer->imageApp2;
        $this->linkApp3    = $footer->linkApp3;
        $this->imageApp3   = $footer->imageApp3;
        $this->linkApp4    = $footer->linkApp4;
        $this->imageApp4   = $footer->imageApp4;
    }

    public function render()
    {
        $this->authorize('settings-footer-namad', Footer::class);
        return view('livewire.admin.settings.footer.namad');
    }

    public function update()
    {
        $this->authorize('settings-footer-namad', Footer::class);
        $footer = DB::connection('mysql-settings')->table('footers')->limit(1);

        $footer->update([
            'enamad'     =>      $this->enamad,
            'linkApp1'   =>      $this->linkApp1,
            'imageApp1'  =>      $this->imageApp1,
            'linkApp2'   =>      $this->linkApp2,
            'imageApp2'  =>      $this->imageApp2,
            'linkApp3'   =>      $this->linkApp3,
            'imageApp3'  =>      $this->imageApp3,
            'linkApp4'   =>      $this->linkApp4,
            'imageApp4'  =>      $this->imageApp4,
        ]);

        //? Create Log
        Log::logWritter('update', 'نمادهای سایت ویرایش شد');

        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ویرایش شد');
    }
}
