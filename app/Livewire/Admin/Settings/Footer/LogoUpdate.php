<?php

namespace App\Livewire\Admin\Settings\Footer;

use Livewire\Component;
use App\Models\Admin\Log;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Admin\Settings\FooterLogo;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class LogoUpdate extends Component
{
    use AuthorizesRequests;
    use WithFileUploads;
    use WithPagination;

    public $title, $image, $type, $isActive;
    public FooterLogo $footerLogo;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';
    public $deleteId;
    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function mount(FooterLogo $footerLogo)
    {
        $this->title    = $footerLogo->title;
        $this->type     = $footerLogo->type;
        $this->isActive = $footerLogo->isActive;
    }

    protected $rules = [
        'title'     =>  'required',
        'type'      =>  'required',
        'isActive'  =>  'nullable',
    ];

    public function updateLogo()
    {
        $this->authorize('settings-footer-logo-edit', FooterLogo::class);
        $validate = $this->validate();

        $this->footerLogo->update($validate);

        if($this->image) {
            $uploadImage = $this->uploadImage();
            $this->footerLogo->update([
                'image' => $uploadImage,
            ]);
        }

        //! Create Log
        Log::logWritter('update', 'لوگوی فوتر ویرایش شد - ' . $this->footerLogo->title);

        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ویرایش شد');
        return redirect()->route('admin.settings.footer.logo');
    }

    public function uploadImage()
    {
        $year = now()->year;
        $month = now()->month;
        $directory = "footerlogo/$year/$month";
        $name = time() . '-' .$this->image->getClientOriginalName();
        $this->image->storeAs($directory, $name);
        return "$directory/$name";
    }

    public function loadLogo()
    {
        $this->readyToload = true;
    }

    public function status($id)
    {
        $this->authorize('settings-footer-logo-edit', FooterLogo::class);
        $logo = FooterLogo::find($id);

        if($logo->isActive == 1){
            $logo->update([
                'isActive' => 0,
            ]);
        }
        elseif($logo->isActive == 0) {
            $logo->update([
                'isActive' => 1,
            ]);
        }

        //! Create Log
        Log::logWritter('update', 'وضعیت لوگوی فوتر تغییر کرد - ' . $logo->title);

        $this->dispatch('toast', 'success', 'وضعیت با موفقیت تغییر یافت');
    }

    public function deleteConfirmation($id)
    {
        $this->deleteId = $id;
        $this->dispatch('show-delete-confirmation');
    }

    public function delete()
    {
        $this->authorize('settings-footer-logo-delete', FooterLogo::class);
        $logo = FooterLogo::where('id', $this->deleteId)->first();
        $logo->delete();

        //! Create Log
        Log::logWritter('delete', 'لوگوی فوتر حذف شد - ' . $logo->title);
    }

    public function render()
    {
        $this->authorize('settings-footer-logo', FooterLogo::class);
        $logos = $this->readyToload ? FooterLogo::where('title', 'like', '%'.$this->search.'%')->latest()->paginate(10) : [];
        $footerLogo = $this->footerLogo;
        $footerLogo->isActive == 1 ? $footerLogo->isActive = true : $footerLogo->isActive = false;

        return view('livewire.admin.settings.footer.logo-update', compact('footerLogo', 'logos'));
    }
}
