<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => '/management' , 'middleware' => ['web', 'auth']], function () {
    //******************************?Home******************************
    Route::get('/', App\Livewire\Admin\Pages\Index::class)->name('admin.home');

    //******************************?Settings******************************
    Route::get('/settings/footer', App\Livewire\Admin\Settings\Footer\Index::class)->name('admin.settings.footer');
    Route::get('/settings/footer/label', App\Livewire\Admin\Settings\Footer\Label::class)->name('admin.settings.footer.label');
    Route::get('/settings/footer/socialmedia', App\Livewire\Admin\Settings\Footer\Social::class)->name('admin.settings.footer.social');
    Route::get('/settings/footer/namad', App\Livewire\Admin\Settings\Footer\Namad::class)->name('admin.settings.footer.namad');

    Route::get('/settings/footer/logo', App\Livewire\Admin\Settings\Footer\Logo::class)->name('admin.settings.footer.logo');
    Route::get('/settings/footer/logo/{footerLogo}', App\Livewire\Admin\Settings\Footer\LogoUpdate::class)->name('admin.settings.footer.logo.update');
    Route::get('/settings/footer/trashed/logo', App\Livewire\Admin\Settings\Footer\LogoTrash::class)->name('admin.settings.footer.logo.trash');

    Route::get('/settings/footer/menu', App\Livewire\Admin\Settings\Footer\Menu::class)->name('admin.settings.footer.menu');
    Route::get('/settings/footer/menu/{footerMenu}', App\Livewire\Admin\Settings\Footer\MenuUpdate::class)->name('admin.settings.footer.menu.update');

    Route::get('/settings/silder/index', App\Livewire\Admin\Settings\Slider\Index::class)->name('admin.settings.slider');

    //******************************?Log******************************
    Route::get('/logs', App\Livewire\Admin\Logs\Index::class)->name('admin.logs');

    //******************************?Permissions******************************
    Route::get('/permissions', App\Livewire\Admin\Permissions\Index::class)->name('admin.permissions');
    Route::get('/permissions/edit/{permission}', App\Livewire\Admin\Permissions\Edit::class)->name('admin.permissions.edit');
    Route::get('/permissions/trashed', App\Livewire\Admin\Permissions\Trash::class)->name('admin.permissions.trash');

    //******************************?Roles******************************
    Route::get('/roles', App\Livewire\Admin\Roles\Index::class)->name('admin.roles');
    Route::get('/roles/edit/{role}', App\Livewire\Admin\Roles\Edit::class)->name('admin.roles.edit');
    Route::get('/roles/trashed', App\Livewire\Admin\Roles\Trash::class)->name('admin.roles.trash');

    //******************************?Users******************************
    Route::get('/users', App\Livewire\Admin\Users\Index::class)->name('admin.users');
    Route::get('/users/create', App\Livewire\Admin\Users\Create::class)->name('admin.users.create');
    Route::get('/users/edit/{user}', App\Livewire\Admin\Users\Edit::class)->name('admin.users.edit');
    Route::get('/users/trashed', App\Livewire\Admin\Users\Trash::class)->name('admin.users.trash');
    Route::get('/users/permission/{user}', App\Livewire\Admin\Users\Permission::class)->name('admin.users.permission');
    Route::get('/users/info/{user}', App\Livewire\Admin\Users\Info::class)->name('admin.users.info');


    //******************************?Products******************************
    Route::get('/products', App\Livewire\Admin\Products\Products\Index::class)->name('admin.products');
    Route::get('/products/create', App\Livewire\Admin\Products\Products\Create::class)->name('admin.products.create');
    Route::get('/products/edit/{product}', App\Livewire\Admin\Products\Products\Edit::class)->name('admin.products.edit');
    Route::get('/products/trashed', App\Livewire\Admin\Products\Products\Trash::class)->name('admin.products.trash');
    Route::get('/products/galleries', App\Livewire\Admin\Products\Galleries\Index::class)->name('admin.products.galleries');
    Route::get('/products/prices', App\Livewire\Admin\Products\Price\Index::class)->name('admin.products.prices');

    //******************************?Product Categories Level 1******************************
    Route::get('/products/categories', App\Livewire\Admin\Products\Categories\Create\Index::class)->name('admin.products.categories');
    Route::get('/products/categories/edit/{category}', App\Livewire\Admin\Products\Categories\Edit\Index::class)->name('admin.products.categories.edit');
    Route::get('/products/categories/trashed', App\Livewire\Admin\Products\Categories\Trash::class)->name('admin.products.categories.trash');

    //******************************?Product Categories Level 2******************************
    Route::get('/products/categories/level2', App\Livewire\Admin\Products\Categories\Create\Level2::class)->name('admin.products.categories.level2');
    Route::get('/products/categories/level2/edit/{category}', App\Livewire\Admin\Products\Categories\Edit\Level2::class)->name('admin.products.categories.level2.edit');

    //******************************?Product Categories Level 2******************************
    Route::get('/products/categories/level3', App\Livewire\Admin\Products\Categories\Create\Level3::class)->name('admin.products.categories.level3');
    Route::get('/products/categories/level3/edit/{category}', App\Livewire\Admin\Products\Categories\Edit\Level3::class)->name('admin.products.categories.level3.edit');

    //******************************?Product Brands******************************
    Route::get('/products/brands', App\Livewire\Admin\Products\Brands\Index::class)->name('admin.products.brands');
    Route::get('/products/brands/edit/{brand}', App\Livewire\Admin\Products\Brands\Edit::class)->name('admin.products.brands.edit');
    Route::get('/products/brands/trashed', App\Livewire\Admin\Products\Brands\Trash::class)->name('admin.products.brands.trash');

    //******************************?Product Guaranties******************************
    Route::get('/products/guaranties', App\Livewire\Admin\Products\Guaranties\Index::class)->name('admin.products.guaranties');
    Route::get('/products/guaranties/edit/{guaranty}', App\Livewire\Admin\Products\Guaranties\Edit::class)->name('admin.products.guaranties.edit');
    Route::get('/products/guaranties/trashed', App\Livewire\Admin\Products\Guaranties\Trash::class)->name('admin.products.guaranties.trash');

    //******************************?Product Tags******************************
    Route::get('/products/tags', App\Livewire\Admin\Products\Tags\Index::class)->name('admin.products.tags');
    Route::get('/products/tags/edit/{tag}', App\Livewire\Admin\Products\Tags\Edit::class)->name('admin.products.tags.edit');

    //******************************?Product Colors******************************
    Route::get('/products/colors', App\Livewire\Admin\Products\Colors\Index::class)->name('admin.products.colors');
    Route::get('/products/colors/edit/{color}', App\Livewire\Admin\Products\Colors\Edit::class)->name('admin.products.colors.edit');
    Route::get('/products/colors/trashed', App\Livewire\Admin\Products\Colors\Trash::class)->name('admin.products.colors.trash');

    //******************************?Product Attributes******************************
    Route::get('/products/attributes', App\Livewire\Admin\Products\Attributes\Index::class)->name('admin.products.attributes');
    Route::get('/products/attributes/edit/{attribute}', App\Livewire\Admin\Products\Attributes\Edit::class)->name('admin.products.attributes.edit');
    Route::get('/products/attributes/trashed', App\Livewire\Admin\Products\Attributes\Trash::class)->name('admin.products.attributes.trash');

    Route::get('/products/attributes/{attribute}/values', App\Livewire\Admin\Products\Attributes\Values\Index::class)->name('admin.products.attributes.values');
    Route::get('/products/attributes/{attribute}/values/edit/{attributeValue}', App\Livewire\Admin\Products\Attributes\Values\Edit::class)->name('admin.products.attributes.values.edit');

    Route::get('/products/attributes/{product}', 'App\Http\Controllers\Admin\ProductController@index')->name('admin.products.attributes.index');
    Route::post('/products/attributes/store/{product}', 'App\Http\Controllers\Admin\ProductController@store')->name('admin.products.attributes.store');

    //******************************?Order******************************
    Route::get('/orders', App\Livewire\Admin\Products\Order\Index::class)->name('admin.order.index');
    Route::get('/carts', App\Livewire\Admin\Products\Cart\Index::class)->name('admin.cart.index');
    Route::get('/product/orders/{id}/edit', 'App\Http\Controllers\Admin\OrderController@status')->name('admin.order.status.edit');
    Route::post('/product/orders/{id}/update', 'App\Http\Controllers\Admin\OrderController@update')->name('admin.order.status.update');

    //******************************?Transaction******************************
    Route::get('/transactions', App\Livewire\Admin\Products\Transaction\Index::class)->name('admin.transaction.index');

    //******************************?Transaction******************************
    Route::get('/payments', App\Livewire\Admin\Products\Payment\Index::class)->name('admin.payments.index');

    //******************************?Vendors******************************
    Route::get('/vendors', App\Livewire\Admin\Vendor\Index::class)->name('admin.vendors');
});
