<?php

namespace App\Livewire\Admin\Settings\Footer;

use Livewire\Component;
use App\Models\Admin\Log;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Admin\Settings\FooterLogo;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Logo extends Component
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

    public function mount()
    {
        $this->footerLogo = new FooterLogo;
    }

    protected $rules = [
        'title' =>  'required',
        'type'  =>  'required',
        'image' =>  'nullable',
    ];

    public function logoForm()
    {
        $this->authorize('settings-footer-logo-create', FooterLogo::class);
        $this->validate();

        $logo = $this->footerLogo->query()->create([
            'title' => $this->title,
            'type' =>  $this->type,
            'isActive' => 1,
        ]);

        if($this->image) {
            $logo->update([
                'image' => $this->uploadImage(),
            ]);
        }

        //! Create Log
        Log::logWritter('create', 'لوگوی فوتر ایجاد شد - ' . $logo->title);

        $this->resetForm();
        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ثبت شد');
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

    public function resetForm()
    {
        $this->title  = null;
        $this->type   = null;
        $this->image  = null;
        $this->image  = null;
    }

    public function render()
    {
        $this->authorize('settings-footer-logo', FooterLogo::class);
        $logos = $this->readyToload ? FooterLogo::where('title', 'like', '%'.$this->search.'%')->latest()->paginate(5) : [];

        return view('livewire.admin.settings.footer.logo', compact('logos'));
    }
}
