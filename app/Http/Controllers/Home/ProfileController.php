<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\admin\products\Category;
use App\Models\Admin\products\Guaranty;
use App\Models\Admin\products\Product;
use App\Models\City;
use App\Models\Financial;
use App\Models\Payment;
use App\Models\Price;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class ProfileController extends Controller
{
    public function getCities($id)
    {
        $city_id = City::where('province', $id)->get();

        return response()->json($city_id);
    }

    public function store(Request $request)
    {
        $request['user_id'] = Auth::user()->id;
        Address::create($request->all());

        return back();
    }

    public function vendorRequest(User $user)
    {
        $user->update([
            'vendor_request' => 1,
        ]);

        return back();
    }

    public function product()
    {
        $user = Auth::user();
        $products = Product::where('isActive', 1)->get();
        $guaranties = Guaranty::where('isActive', 1)->get();
        $productsVendor = Price::where('user_id', Auth::id())->get();
        $financial = Financial::where('vendor_id', $user->id)->where('status', 'unpaid')->pluck('price')->sum();
        $financial = $financial * 80 / 100;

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

        return view('livewire.home.profile.products', compact('user', 'categories', 'footer', 'footerLogoTop', 'footerLogoBottom',
            'menus1', 'menus2', 'menus3', 'slider', 'banner4', 'banner2Top', 'banner2Bottom', 'bannerBottom', 'products', 'guaranties',
            'productsVendor', 'financial'));
    }

    public function productStore(Request $request)
    {
        $price = Price::create([
            'user_id'       => Auth::id(),
            'product_id'    => $request->product_id,
            'guaranty_id'   => $request->guaranty_id,
            'price'         => $request->price,
            'number'        => $request->number,
        ]);

        return back();
    }

    public function paymentRequest()
    {
        $financial = Financial::where('vendor_id', Auth::id())->where('status', 'unpaid')->pluck('price')->sum();
        $financial = $financial * 80 / 100;
        Payment::create([
            'vendor_id' =>  Auth::id(),
            'price'     =>  $financial,
            'status'    =>  'unpaid'
        ]);

        $financial = Financial::where('vendor_id', Auth::id())->where('status', 'unpaid')->get();
        foreach($financial as $item) {
            $item->update([
                'status'    =>  'paid',
            ]);
        }

        return back();
    }

    public function paymentList()
    {
        $user = Auth::user();
        $financial = Financial::where('vendor_id', $user->id)->where('status', 'unpaid')->pluck('price')->sum();
        $financial = $financial * 80 / 100;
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

        $payments = Payment::where('vendor_id', $user->id)->get();

        return view('livewire.home.profile.payments', compact('user', 'categories', 'footer', 'footerLogoTop', 'footerLogoBottom',
        'menus1', 'menus2', 'menus3', 'slider', 'banner4', 'banner2Top', 'banner2Bottom', 'bannerBottom', 'financial', 'payments'));
    }

    public function logout()
    {
        Auth::logout();
        return to_route('home');
    }
}
