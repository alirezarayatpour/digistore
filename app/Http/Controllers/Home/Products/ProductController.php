<?php

namespace App\Http\Controllers\Home\Products;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Admin\products\Product;
use App\Models\admin\products\Category;
use App\Models\Admin\products\Image;
use App\Models\Price;

class ProductController extends Controller
{
    public function single($slug)
    {
        $product = Product::where('slug', $slug)->first();
        $categories = Category::where('level', 1)->where('isActive', 1)->get();
        $footer = DB::connection('mysql-settings')->table('footers')->get();
        $footer = $footer[0];
        $footerLogoTop = DB::connection('mysql-settings')->table('footer-logos')->where('isActive', 1)->where('type', 'top')->get();
        $footerLogoBottom = DB::connection('mysql-settings')->table('footer-logos')->where('isActive', 1)->where('type', 'bottom')->get();
        $menus1 = DB::connection('mysql-settings')->table('footer-menus')->where('isActive', 1)->where('type', 'widgetLabel1')->get();
        $menus2 = DB::connection('mysql-settings')->table('footer-menus')->where('isActive', 1)->where('type', 'widgetLabel2')->get();
        $menus3 = DB::connection('mysql-settings')->table('footer-menus')->where('isActive', 1)->where('type', 'widgetLabel3')->get();
        $images = Image::where('product_id', $product->id)->get();
        $attributes = DB::connection('mysql-products')->table('attribute_product')->where('product_id', $product->id)->get();

        $productsVendor = Price::where('product_id', $product->id)->where('isActive', 1)->get();

        return view('livewire.home.products.single', compact('product', 'categories', 'footer', 'footerLogoTop', 'footerLogoBottom',
            'menus1', 'menus2', 'menus3', 'images', 'attributes', 'productsVendor'));
    }

    public function category($slug)
    {
        $categories = Category::where('level', 1)->where('isActive', 1)->get();
        $footer = DB::connection('mysql-settings')->table('footers')->get();
        $footer = $footer[0];
        $footerLogoTop = DB::connection('mysql-settings')->table('footer-logos')->where('isActive', 1)->where('type', 'top')->get();
        $footerLogoBottom = DB::connection('mysql-settings')->table('footer-logos')->where('isActive', 1)->where('type', 'bottom')->get();
        $menus1 = DB::connection('mysql-settings')->table('footer-menus')->where('isActive', 1)->where('type', 'widgetLabel1')->get();
        $menus2 = DB::connection('mysql-settings')->table('footer-menus')->where('isActive', 1)->where('type', 'widgetLabel2')->get();
        $menus3 = DB::connection('mysql-settings')->table('footer-menus')->where('isActive', 1)->where('type', 'widgetLabel3')->get();

        $category = Category::where('slug', $slug)->first();
        // $products = Product::where('level1_id', $category->id)
        // ->where('level2_id', $category->id)
        // ->where('level3_id', $category->id)
        // ->where('isActive', 1)->get();

        $products = Product::where('level1_id', $category->id)->orWhere([
            ['level2_id', $category->id],
            ['level3_id', $category->id]
            ])->get();

        return view('livewire.home.products.category', compact('categories', 'footer', 'footerLogoTop', 'footerLogoBottom',
            'menus1', 'menus2', 'menus3', 'products'));
    }
}
