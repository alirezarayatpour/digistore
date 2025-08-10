<?php

namespace App\Livewire\Admin\Settings\Footer;

use Livewire\Component;
use App\Models\Admin\Log;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Admin\Settings\FooterLogo;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class LogoTrash extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public FooterLogo $footerLogo;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';
    public $deleteId;
    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function mount()
    {
        $this->footerLogo = new FooterLogo;
    }

    public function loadLogo()
    {
        $this->readyToload = true;
    }

    public function deleteConfirmation($id)
    {
        $this->deleteId = $id;
        $this->dispatch('show-delete-confirmation');
    }

    public function delete()
    {
        $this->authorize('settings-footer-logo-forceDelete', FooterLogo::class);
        $logo = FooterLogo::withTrashed()->where('id', $this->deleteId)->first();
        // Storage::delete("storage", $logo->image);
        $logo->forceDelete();

        //! Create Log
        Log::logWritter('delete', 'لوگوی فوتر برای همیشه حذف شد - ' . $logo->title);
    }

    public function restore($id)
    {
        $this->authorize('settings-footer-logo-restore', FooterLogo::class);
        $logo = FooterLogo::withTrashed()->find($id);
        $logo->restore();

        //! Create Log
        Log::logWritter('restore', 'لوگوی فوتر بازیابی شد - ' . $logo->title);
        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت بازیابی شد');
    }

    public function render()
    {
        $this->authorize('settings-footer-logo', FooterLogo::class);
        $logos = $this->readyToload ? FooterLogo::where('title', 'like', '%'.$this->search.'%')->onlyTrashed()->latest()->paginate(10) : [];

        return view('livewire.admin.settings.footer.logo-trash', compact('logos'));
    }
}
