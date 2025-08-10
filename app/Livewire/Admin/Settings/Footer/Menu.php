<?php

namespace App\Livewire\Admin\Settings\Footer;

use Livewire\Component;
use App\Models\Admin\Log;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use App\Models\Admin\Settings\FooterMenu;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Menu extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public $title, $url, $type, $isActive;
    public FooterMenu $footerMenu;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';
    public $deleteId;
    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function mount()
    {
        $this->footerMenu = new FooterMenu;
    }

    protected $rules = [
        'title' =>  'required',
        'type'  =>  'required',
        'url'   =>  'required',
    ];

    public function menuForm()
    {
        $this->authorize('settings-footer-menu-create', FooterMenu::class);
        $this->validate();

        $this->footerMenu->query()->create([
            'title' =>  $this->title,
            'type'  =>  $this->type,
            'url'   =>  $this->url,
            'isActive' => 1,
        ]);

        //! Create Log
        Log::logWritter('create', 'منوی فوتر ایجاد شد - ' . $this->footerMenu->title);

        $this->resetForm();
        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ثبت شد');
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

    public function resetForm()
    {
        $this->title  = null;
        $this->type   = null;
        $this->url    = null;
    }

    public function render()
    {
        $this->authorize('settings-footer-menu', FooterMenu::class);
        $menus = $this->readyToload ? FooterMenu::where('title', 'like', '%'.$this->search.'%')->latest()->paginate(5) : [];
        $footer = DB::connection('mysql-settings')->table('footers')->first();
        $widgetLabel [] = $footer->widgetLabel1;
        $widgetLabel [] = $footer->widgetLabel2;
        $widgetLabel [] = $footer->widgetLabel3;

        return view('livewire.admin.settings.footer.menu', compact('menus', 'widgetLabel'));
    }
}
