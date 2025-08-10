<?php

namespace App\Http\Controllers;

use App\Models\admin\products\Category;
use App\Models\Admin\products\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $categories = Category::where('level', 1)->where('isActive', 1)->get();

        $footer = DB::connection('mysql-settings')->table('footers')->get();
        $footer = $footer[0];
        $footerLogoTop = DB::connection('mysql-settings')->table('footer-logos')->where('isActive', 1)->where('type', 'top')->get();
        $footerLogoBottom = DB::connection('mysql-settings')->table('footer-logos')->where('isActive', 1)->where('type', 'bottom')->get();
        $menus1 = DB::connection('mysql-settings')->table('footer-menus')->where('isActive', 1)->where('type', 'widgetLabel1')->get();
        $menus2 = DB::connection('mysql-settings')->table('footer-menus')->where('isActive', 1)->where('type', 'widgetLabel2')->get();
        $menus3 = DB::connection('mysql-settings')->table('footer-menus')->where('isActive', 1)->where('type', 'widgetLabel3')->get();

        $offProducts = Product::all();

        $slider = DB::connection('mysql-settings')->table('sliders')->where('position', 'slider')->limit(3)->get();
        $banner4 = DB::connection('mysql-settings')->table('sliders')->where('position', 'banner4')->limit(4)->get();
        $banner2Top = DB::connection('mysql-settings')->table('sliders')->where('position', 'banner2Top')->limit(2)->get();
        $banner2Bottom = DB::connection('mysql-settings')->table('sliders')->where('position', 'banner2Bottom')->limit(2)->get();
        $bannerBottom = DB::connection('mysql-settings')->table('sliders')->where('position', 'bannerBottom')->first();

        return view('livewire.home.pages.index', compact('categories', 'footer', 'footerLogoTop', 'footerLogoBottom',
            'menus1', 'menus2', 'menus3', 'offProducts', 'slider', 'banner4', 'banner2Top', 'banner2Bottom', 'bannerBottom'));
    }

    public function search(Request $request)
    {
        $categories = Category::where('level', 1)->where('isActive', 1)->get();
        $footer = DB::connection('mysql-settings')->table('footers')->get();
        $footer = $footer[0];
        $footerLogoTop = DB::connection('mysql-settings')->table('footer-logos')->where('isActive', 1)->where('type', 'top')->get();
        $footerLogoBottom = DB::connection('mysql-settings')->table('footer-logos')->where('isActive', 1)->where('type', 'bottom')->get();
        $menus1 = DB::connection('mysql-settings')->table('footer-menus')->where('isActive', 1)->where('type', 'widgetLabel1')->get();
        $menus2 = DB::connection('mysql-settings')->table('footer-menus')->where('isActive', 1)->where('type', 'widgetLabel2')->get();
        $menus3 = DB::connection('mysql-settings')->table('footer-menus')->where('isActive', 1)->where('type', 'widgetLabel3')->get();
        $slider = DB::connection('mysql-settings')->table('sliders')->where('position', 'slider')->limit(3)->get();
        $banner4 = DB::connection('mysql-settings')->table('sliders')->where('position', 'banner4')->limit(4)->get();
        $banner2Top = DB::connection('mysql-settings')->table('sliders')->where('position', 'banner2Top')->limit(2)->get();
        $banner2Bottom = DB::connection('mysql-settings')->table('sliders')->where('position', 'banner2Bottom')->limit(2)->get();
        $bannerBottom = DB::connection('mysql-settings')->table('sliders')->where('position', 'bannerBottom')->first();

        $title = $request['title'];
        $search = Product::where('title', 'like', '%' . $title .'%')->get();

        return view('livewire.home.products.search', compact('categories', 'footer', 'footerLogoTop', 'footerLogoBottom',
            'menus1', 'menus2', 'menus3', 'slider', 'banner4', 'banner2Top', 'banner2Bottom', 'bannerBottom', 'search'));
    }

    public function logout()
    {
        Auth::logout();
        return to_route('home');
    }
}
