<?php

namespace App\Livewire\Admin\Products\Tags;

use Livewire\Component;
use App\Models\Admin\Log;
use App\Models\admin\products\Tag;
use Livewire\WithPagination;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Edit extends Component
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

    public function mount(Tag $tag)
    {
        $this->title    =   $tag->title;
    }

    protected $rules = [
        'title'             =>  'required',
    ];

    public function updateTag()
    {
        $this->authorize('product-tags-edit', Tag::class);
        $validate = $this->validate();

        $this->tag->update($validate);

        if($this->title) {
            $this->tag->update([
                'slug'     => str_replace(' ', '-', $this->title),
            ]);
        }

        //! Create Log
        Log::logWritter('update', 'برچسب محصول ویرایش شد - ' . $this->tag->title);

        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ویرایش شد');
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
        $this->authorize('product-tags-delete', Tag::class);
        $tag = Tag::where('id', $this->deleteId)->first();
        $tag->delete();

        //! Create Log
        Log::logWritter('delete', 'یک برچسب محصول برای همیشه حذف شد - ' . $tag->title);
    }

    public function render()
    {
        $this->authorize('product-tags-edit', Tag::class);
        $tags = $this->readyToload ? Tag::where('title', 'like', '%'.$this->search.'%')->latest()->paginate(10) : [];
        $tag = $this->tag;
        $tag->isActive == 1 ? $tag->isActive = true : $tag->isActive = false;

        return view('livewire.admin.products.tags.edit', compact('tags', 'tag'));
    }
}
