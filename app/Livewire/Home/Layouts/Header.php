<?php

namespace App\Livewire\Home\Layouts;

use App\Models\admin\products\Category;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Header extends Component
{
    public function render()
    {
        $categories = Category::where('level', 1)->where('isActive', 1)->get();
        $bannerTop = DB::connection('mysql-settings')->table('sliders')->where('position', 'bannerTop')->first();

        return view('livewire.home.layouts.header', compact('categories', 'bannerTop'));
    }
}
