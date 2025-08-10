<?php

namespace App\Livewire\Admin\Products\Tags;

use Livewire\Component;
use App\Models\Admin\Log;
use App\Models\admin\products\Tag;
use Livewire\WithPagination;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Index extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public $title, $slug, $isActive;
    public Tag $tag;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';
    public $deleteId;
    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function mount()
    {
        $this->tag = new Tag();
    }

    protected $rules = [
        'title'             =>  'required',
        'slug'              =>  'nullable',
        'isActive'          =>  'nullable',
    ];

    public function tagForm()
    {
        $this->authorize('product-tags-create', Tag::class);
        $this->validate();

        $tag = $this->tag->query()->create([
            'title'             => $this->title,
            'slug'              => str_replace(' ', '-', $this->title),
            'isActive'          => 1,
        ]);

        //! Create Log
        Log::logWritter('create', 'برچسب برای محصول ایجاد شد - ' . $tag->title);

        $this->resetForm();
        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ثبت شد');
    }

    public function loadTag()
    {
        $this->readyToload = true;
    }

    public function status($id)
    {
        $this->authorize('product-tags-edit', Tag::class);
        $tag = Tag::find($id);

        if($tag->isActive == 1){
            $tag->update([
                'isActive' => 0,
            ]);
        }
        elseif($tag->isActive == 0) {
            $tag->update([
                'isActive' => 1,
            ]);
        }

        //! Create Log
        Log::logWritter('update', 'وضعیت برچسب محصول تغییر کرد - ' . $tag->title);

        $this->dispatch('toast', 'success', 'وضعیت با موفقیت تغییر یافت');
    }

    public function deleteConfirmation($id)
    {
        $this->deleteId = $id;
        $this->dispatch('show-delete-confirmation');
    }

    public function delete()
    {
        $this->authorize('product-tags-forceDelete', Tag::class);
        $tag = Tag::where('id', $this->deleteId)->first();
        $tag->delete();

        //! Create Log
        Log::logWritter('delete', 'یک برچسب محصول برای همیشه حذف شد - ' . $tag->title);
    }

    public function resetForm()
    {
        $this->title      = null;
    }

    public function render()
    {
        $this->authorize('product-tags', Tag::class);
        $tags = $this->readyToload ? Tag::where('title', 'like', '%'.$this->search.'%')->latest()->paginate(10) : [];

        return view('livewire.admin.products.tags.index', compact('tags'));
    }
}
