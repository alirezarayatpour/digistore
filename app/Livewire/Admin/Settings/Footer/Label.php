<?php

namespace App\Livewire\Admin\Settings\Footer;

use Livewire\Component;
use App\Models\Admin\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\Admin\Settings\Footer;

class Label extends Component
{
    use AuthorizesRequests;

    public $upLabel ,$phoneLabel ,$supportLabel ,$widgetLabel1 ,$widgetLabel2 ,$widgetLabel3 ,
           $socialLabel ,$rssLabel ,$aboutHeadLabel ,$aboutBodyLabel ,$copyright;

    public function __construct ()
    {
        $footer = DB::connection('mysql-settings')->table('footers')->first();

        $this->upLabel          = $footer->upLabel;
        $this->phoneLabel       = $footer->phoneLabel;
        $this->supportLabel     = $footer->supportLabel;
        $this->widgetLabel1     = $footer->widgetLabel1;
        $this->widgetLabel2     = $footer->widgetLabel2;
        $this->widgetLabel3     = $footer->widgetLabel3;
        $this->socialLabel      = $footer->socialLabel;
        $this->rssLabel         = $footer->rssLabel;
        $this->aboutHeadLabel   = $footer->aboutHeadLabel;
        $this->aboutBodyLabel   = $footer->aboutBodyLabel;
        $this->copyright        = $footer->copyright;
    }

    public function render()
    {
        $this->authorize('settings-footer-label', Footer::class);
        return view('livewire.admin.settings.footer.label');
    }

    public function update()
    {
        $this->authorize('settings-footer-label', Footer::class);
        
        $footer = DB::connection('mysql-settings')->table('footers')->limit(1);

        //! Validate
        $this->validate([
            'upLabel'        => 'required',
            'phoneLabel'     => 'required',
            'supportLabel'   => 'required',
            'widgetLabel1'   => 'required',
            'widgetLabel2'   => 'required',
            'widgetLabel3'   => 'required',
            'socialLabel'    => 'required',
            'rssLabel'       => 'required',
            'aboutHeadLabel' => 'required',
            'aboutBodyLabel' => 'required',
            'copyright'      => 'required',
        ]);

        //! Update
        $footer->update([
            'upLabel'        => $this->upLabel,
            'phoneLabel'     => $this->phoneLabel,
            'supportLabel'   => $this->supportLabel,
            'widgetLabel1'   => $this->widgetLabel1,
            'widgetLabel2'   => $this->widgetLabel2,
            'widgetLabel3'   => $this->widgetLabel3,
            'socialLabel'    => $this->socialLabel,
            'rssLabel'       => $this->rssLabel,
            'aboutHeadLabel' => $this->aboutHeadLabel,
            'aboutBodyLabel' => $this->aboutBodyLabel,
            'copyright'      => $this->copyright,
        ]);

        //? Create Log
        Log::logWritter('update', 'برچسب های فوتر ویرایش شد');

        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ویرایش شد');
    }
}
