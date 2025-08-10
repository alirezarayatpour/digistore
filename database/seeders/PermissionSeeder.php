<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('permissions')->insert([
            [
                'title' => 'dashborad',
                'description' => 'داشبورد پنل مدیریت',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'logs',
                'description' => 'گزارشات سیستم',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'settings-footer',
                'description' => 'تنظیمات فوتر سایت',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'settings-footer-label',
                'description' => 'ویرایش برچسب های فوتر سایت',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'settings-footer-social',
                'description' => 'ویرایش شبکه های اجتماعی در فوتر سایت',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'settings-footer-namad',
                'description' => 'ویرایش نمادهای سایت',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            //!!!!!!!!!! Begin FooterLogo !!!!!!!!!!
            [
                'title' => 'settings-footer-logo',
                'description' => 'لوگوی فوتر سایت',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'settings-footer-logo-create',
                'description' => 'ایجاد لوگوی فوتر سایت',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'settings-footer-logo-edit',
                'description' => 'ویرایش لوگوی فوتر سایت',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'settings-footer-logo-delete',
                'description' => 'حذف موقت لوگوی فوتر سایت',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'settings-footer-logo-trash',
                'description' => 'سطل زباله لوگوی فوتر سایت',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'settings-footer-logo-restore',
                'description' => 'بازیابی لوگوی فوتر سایت',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'settings-footer-logo-forceDelete',
                'description' => 'حذف کامل لوگوی فوتر سایت',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            //!!!!!!!!!! End FooterLogo !!!!!!!!!!

            //!!!!!!!!!! Begin FooterMenu !!!!!!!!!!
            [
                'title' => 'settings-footer-menu',
                'description' => 'منوی فوتر سایت',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'settings-footer-menu-create',
                'description' => 'ایجاد منوی فوتر سایت',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'settings-footer-menu-edit',
                'description' => 'ویرایش منوی فوتر سایت',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'settings-footer-menu-delete',
                'description' => 'حذف کامل منوی فوتر سایت',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            //!!!!!!!!!! End FooterMenu !!!!!!!!!!

            //!!!!!!!!!! Begin Permissions !!!!!!!!!!
            [
                'title' => 'permissions',
                'description' => 'سطح دسترسی',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'permissions-create',
                'description' => 'ایجاد سطح دسترسی',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'permissions-edit',
                'description' => 'ویرایش سطح دسترسی',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'permissions-delete',
                'description' => 'حذف موقت سطح دسترسی',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'permissions-trash',
                'description' => 'سطل زباله سطح دسترسی',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'permissions-restore',
                'description' => 'بازیابی سطح دسترسی',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'permissions-forceDelete',
                'description' => 'حذف کامل سطح دسترسی',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            //!!!!!!!!!! End Permissions !!!!!!!!!!

            //!!!!!!!!!! Begin Roles !!!!!!!!!!
            [
                'title' => 'roles',
                'description' => 'نقش',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'roles-create',
                'description' => 'ایجاد نقش',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'roles-edit',
                'description' => 'ویرایش نقش',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'roles-delete',
                'description' => 'حذف موقت نقش',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'roles-trash',
                'description' => 'سطل زباله نقش',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'roles-restore',
                'description' => 'بازیابی نقش',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'roles-forceDelete',
                'description' => 'حذف کامل نقش',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            //!!!!!!!!!! End Roles !!!!!!!!!!

            //!!!!!!!!!! Begin User !!!!!!!!!!
            [
                'title' => 'users',
                'description' => 'مشاهده لیست کاربران',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'users-info',
                'description' => 'نمایش اطلاعات کاربر',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'users-login',
                'description' => 'ورود به پنل کاربر',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'users-permission',
                'description' => 'سطح دسترسی کاربر',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'users-basket',
                'description' => 'تاریخچه خرید کاربر',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'users-edit',
                'description' => 'ویرایش کاربر',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'users-delete',
                'description' => 'حذف موقت کاربر',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'users-trash',
                'description' => 'سطل زباله کاربر',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'users-forceDelete',
                'description' => 'حذف کامل کاربر',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'users-restore',
                'description' => 'بازیابی کاربر',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'users-create',
                'description' => 'ایجاد کاربر',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            //!!!!!!!!!! End User !!!!!!!!!!

            //!!!!!!!!!! Begin Products !!!!!!!!!!
            [
                'title' => 'products',
                'description' => 'محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'products-create',
                'description' => 'افزودن محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'products-trash',
                'description' => 'سطل زباله محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'products-edit',
                'description' => 'ویرایش محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'products-delete',
                'description' => 'حذف موقت محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'products-forceDelete',
                'description' => 'حذف کامل محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'products-restore',
                'description' => 'بازیابی محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            //!!!!!!!!!! End Products !!!!!!!!!!

            //!!!!!!!!!! Begin Product Categories !!!!!!!!!!
            [
                'title' => 'product-categories',
                'description' => 'دسته بندی محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-categories-create',
                'description' => 'افزودن دسته بندی برای محصول',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-categories-trash',
                'description' => 'سطل زباله دسته بندی محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-categories-edit',
                'description' => 'ویرایش دسته بندی محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-categories-delete',
                'description' => 'حذف موقت دسته بندی محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-categories-forceDelete',
                'description' => 'حذف کامل دسته بندی محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-categories-restore',
                'description' => 'بازیابی دسته بندی محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            //!!!!!!!!!! End Product Categories !!!!!!!!!!

            //!!!!!!!!!! Begin Product Brands !!!!!!!!!!
            [
                'title' => 'product-brands',
                'description' => 'برند محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-brands-create',
                'description' => 'افزودن برند برای محصول',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-brands-trash',
                'description' => 'سطل زباله برند محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-brands-edit',
                'description' => 'ویرایش برند محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-brands-delete',
                'description' => 'حذف موقت برند محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-brands-forceDelete',
                'description' => 'حذف کامل برند محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-brands-restore',
                'description' => 'بازیابی برند محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            //!!!!!!!!!! End Product Brands !!!!!!!!!!

            //!!!!!!!!!! Begin Product Guaranties !!!!!!!!!!
            [
                'title' => 'product-guaranties',
                'description' => 'گارانتی محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-guaranties-create',
                'description' => 'افزودن گارانتی برای محصول',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-guaranties-trash',
                'description' => 'سطل زباله گارانتی محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-guaranties-edit',
                'description' => 'ویرایش گارانتی محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-guaranties-delete',
                'description' => 'حذف موقت گارانتی محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-guaranties-forceDelete',
                'description' => 'حذف کامل گارانتی محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-guaranties-restore',
                'description' => 'بازیابی گارانتی محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            //!!!!!!!!!! End Product Guaranties !!!!!!!!!!

            //!!!!!!!!!! Begin Product Tags !!!!!!!!!!
            [
                'title' => 'product-tags',
                'description' => 'برچسب محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-tags-create',
                'description' => 'افزودن برچسب برای محصول',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-tags-trash',
                'description' => 'سطل زباله برچسب محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-tags-edit',
                'description' => 'ویرایش برچسب محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-tags-delete',
                'description' => 'حذف کامل برچسب محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            //!!!!!!!!!! End Product Tags !!!!!!!!!!

            //!!!!!!!!!! Begin Product Colors !!!!!!!!!!
            [
                'title' => 'product-colors',
                'description' => 'رنگ محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-colors-create',
                'description' => 'افزودن رنگ برای محصول',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-colors-trash',
                'description' => 'سطل زباله رنگ محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-colors-edit',
                'description' => 'ویرایش رنگ محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-colors-delete',
                'description' => 'حذف موقت رنگ محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-colors-forceDelete',
                'description' => 'حذف کامل رنگ محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-colors-restore',
                'description' => 'بازیابی رنگ محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            //!!!!!!!!!! End Product Colors !!!!!!!!!!

            //!!!!!!!!!! Begin Product Attributes !!!!!!!!!!
            [
                'title' => 'product-attributes',
                'description' => 'رنگ محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-attributes-create',
                'description' => 'افزودن ویژگی برای محصول',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-attributes-trash',
                'description' => 'سطل زباله ویژگی محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-attributes-edit',
                'description' => 'ویرایش ویژگی محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-attributes-delete',
                'description' => 'حذف موقت ویژگی محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-attributes-forceDelete',
                'description' => 'حذف کامل ویژگی محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'product-attributes-restore',
                'description' => 'بازیابی ویژگی محصولات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            //!!!!!!!!!! End Product Attributes !!!!!!!!!!

            //!!!!!!!!!! Begin Sliders !!!!!!!!!!
            [
                'title' => 'settings-slider',
                'description' => 'اسلایدر صفحه اصلی',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            //!!!!!!!!!! End Sliders !!!!!!!!!!
        ]);
    }
}
