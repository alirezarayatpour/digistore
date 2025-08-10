<?php

namespace App\Livewire\Admin\Settings\Slider;

use Livewire\Component;
use App\Models\Admin\Log;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Admin\Settings\Slider;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Index extends Component
{
    use AuthorizesRequests;
    use WithFileUploads;
    use WithPagination;

    public $alt, $image, $link, $position;
    public Slider $slider;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';
    public $deleteId;
    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function mount()
    {
        $this->slider = new Slider;
    }

    protected $rules = [
        'alt'       =>  'required',
        'link'      =>  'nullable',
        'position'  =>  'required',
        'image'     =>  'nullable',
    ];

    public function sliderForm()
    {
        $this->authorize('settings-slider', Slider::class);
        $this->validate();

        $slider = $this->slider->query()->create([
            'alt'       =>  $this->alt,
            'link'      =>  $this->link,
            'position'  =>  $this->position,
        ]);

        if($this->image) {
            $slider->update([
                'image' => $this->uploadImage(),
            ]);
        }

        //! Create Log
        Log::logWritter('create', 'اسلایدر ایجاد شد - ' . $slider->title);

        $this->resetForm();
        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ثبت شد');
    }

    public function uploadImage()
    {
        $year = now()->year;
        $month = now()->month;
        $directory = "sliders/$year/$month";
        $name = time() . '-' .$this->image->getClientOriginalName();
        $this->image->storeAs($directory, $name);
        return "$directory/$name";
    }

    public function loadSlider()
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
        $this->authorize('settings-slider', Slider::class);
        $slider = Slider::where('id', $this->deleteId)->first();
        $slider->delete();

        //! Create Log
        Log::logWritter('delete', 'اسلایدر حذف شد - ' . $slider->title);
    }

    public function resetForm()
    {
        $this->alt          = null;
        $this->position     = null;
        $this->link         = null;
        $this->image        = null;
    }

    public function render()
    {
        $this->authorize('settings-slider', Slider::class);
        $sliders = $this->readyToload ? Slider::where('position', 'like', '%'.$this->search.'%')->latest()->paginate(5) : [];

        return view('livewire.admin.settings.slider.index', compact('sliders'));
    }
}
