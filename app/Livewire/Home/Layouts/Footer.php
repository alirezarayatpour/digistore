<?php

namespace App\Livewire\Home\Layouts;

use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Footer extends Component
{
    public function render()
    {
        $footer = DB::connection('mysql-settings')->table('footers')->get();
        $footer = $footer[0];

        $footerLogoTop = DB::connection('mysql-settings')->table('footer-logos')->
            where('isActive', 1)->where('type', 'top')->get();

        $footerLogoBottom = DB::connection('mysql-settings')->table('footer-logos')->
            where('isActive', 1)->where('type', 'bottom')->get();

        $menus1 = DB::connection('mysql-settings')->table('footer-menus')->
            where('isActive', 1)->where('type', 'widgetLabel1')->get();

        $menus2 = DB::connection('mysql-settings')->table('footer-menus')->
            where('isActive', 1)->where('type', 'widgetLabel2')->get();

        $menus3 = DB::connection('mysql-settings')->table('footer-menus')->
            where('isActive', 1)->where('type', 'widgetLabel3')->get();

        return view('livewire.home.layouts.footer', compact('footer', 'footerLogoTop', 'footerLogoBottom',
                    'menus1', 'menus2', 'menus3'));
    }
}
