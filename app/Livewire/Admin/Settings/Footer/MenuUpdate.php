<?php

namespace App\Livewire\Admin\Settings\Footer;

use Livewire\Component;
use App\Models\Admin\Log;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Settings\FooterMenu;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class MenuUpdate extends Component
{
    use AuthorizesRequests;
    use WithFileUploads;
    use WithPagination;

    public $title, $url, $type, $isActive;
    public FooterMenu $footerMenu;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';
    public $deleteId;
    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function mount(FooterMenu $footerMenu)
    {
        $this->title    = $footerMenu->title;
        $this->type     = $footerMenu->type;
        $this->url      = $footerMenu->url;
        $this->isActive = $footerMenu->isActive;
    }

    protected $rules = [
        'title'     =>  'required',
        'type'      =>  'required',
        'url'       =>  'required',
        'isActive'  =>  'nullable',
    ];

    public function updateMenu()
    {
        $this->authorize('settings-footer-menu-edit', FooterMenu::class);
        $validate = $this->validate();
        $this->footerMenu->update($validate);

        //! Create Log
        Log::logWritter('update', 'منوی فوتر ویرایش شد - ' . $this->footerMenu->title);

        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ویرایش شد');
    }

    public function loadMenu()
    {
        $this->readyToload = true;
    }

    public function status($id)
    {
        $this->authorize('settings-footer-menu-edit', FooterMenu::class);
        $menu = FooterMenu::find($id);

        if($menu->isActive == 1){
            $menu->update([
                'isActive' => 0,
            ]);
        }
        elseif($menu->isActive == 0) {
            $menu->update([
                'isActive' => 1,
            ]);
        }

        //! Create Log
        Log::logWritter('update', 'وضعیت منوی فوتر تغییر کرد - ' . $menu->title);

        $this->dispatch('toast', 'success', 'وضعیت با موفقیت تغییر یافت');
    }

    public function deleteConfirmation($id)
    {
        $this->deleteId = $id;
        $this->dispatch('show-delete-confirmation');
    }

    public function delete()
    {
        $this->authorize('settings-footer-menu-delete', FooterMenu::class);
        $menu = FooterMenu::where('id', $this->deleteId)->first();
        $menu->delete();

        //! Create Log
        Log::logWritter('delete', 'منوی فوتر حذف شد - ' . $menu->title);
    }

    public function render()
    {
        $this->authorize('settings-footer-menu', FooterMenu::class);
        $menus = $this->readyToload ? FooterMenu::where('title', 'like', '%'.$this->search.'%')->latest()->paginate(5) : [];
        $footerMenu = $this->footerMenu;
        $footerMenu->isActive == 1 ? $footerMenu->isActive = true : $footerMenu->isActive = false;
        $footer = DB::connection('mysql-settings')->table('footers')->first();
        $widgetLabel [] = $footer->widgetLabel1;
        $widgetLabel [] = $footer->widgetLabel2;
        $widgetLabel [] = $footer->widgetLabel3;

        return view('livewire.admin.settings.footer.menu-update', compact('menus', 'footerMenu', 'widgetLabel'));
    }
}
