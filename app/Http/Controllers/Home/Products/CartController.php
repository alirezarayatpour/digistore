<?php

namespace App\Http\Controllers\Home\Products;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\products\Product;
use App\Models\admin\products\Category;
use App\Models\Financial;
use App\Models\Home\Cart as ModelCart;
use App\Models\Home\Item;
use App\Models\Price;
use Gloudemans\Shoppingcart\Facades\Cart;

class CartController extends Controller
{
    public function add_to_cart(Request $request)
    {
        $product = Product::findOrFail($request['id']);
        $cart = Cart::add($product->id, $product->title, $request['number'], $product->discountPrice, $product->weight, ['color' => $request['color']]);

        return back();
    }

    public function remove_cart(Request $request)
    {
        $carts = Cart::content();
        foreach($carts as $cart) {
            Cart::remove($cart->rowId);
        }

        return back();
    }

    public function cart()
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
        $user = Auth::user();

        $carts = Cart::content();
        $count = Cart::content()->count();
        $totalPrice = Cart::subtotal(0,'','');

        $cart = ModelCart::where('user_id', $user->id)->where('status', 'doing')->first();

        if(isset($cart)) {
            $cart->update([
                'price' => $totalPrice,
            ]);
        } else {
            $cart = ModelCart::create([
                'user_id'       => Auth::user()->id,
                'price'         => $totalPrice,
                'status'        => 'doing',
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
        }

        return view('livewire.home.profile.cart', compact('categories', 'footer', 'footerLogoTop', 'footerLogoBottom',
        'menus1', 'menus2', 'menus3', 'offProducts', 'slider', 'banner4', 'banner2Top', 'banner2Bottom', 'bannerBottom', 'carts', 'count', 'totalPrice'));
    }

    public function add_to_cart_price(Request $request)
    {
        $user = Auth::user();
        $price = Price::findOrFail($request['id']);
        $priceTotal = (Cart::subtotal());

        Cart::add($price->product_id, $price->products->title, ['qty' => '1'] , $price->price, $price->products->weight);
        foreach (Cart::content() as $row) {
            $item = Item::create([
                'user_id'       => Auth::id(),
                'product_id'    => $row->id,
                'vendor_id'     => $request['vendor_id'],
                'price'         => $row->price,
                'nubmer'        => $row->qty,
            ]);

            Financial::create([
                'vendor_id' => $request['vendor_id'],
                'item_id'   => $item->id,
                'price'     => $row->price,
                'status'    => 'unpaid',
            ]);
        }

        $cart = ModelCart::where('user_id', $user->id)->where('status', 'doing')->first();
        if(isset($cart)) {
            $cart->update([
                'price' => $price
            ]);
        } else {
            $cart = ModelCart::create([
                'user_id'       => $user->id,
                'price'         => $price,
                'status'        => 'doing',
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
        }

        return back();
    }
}
