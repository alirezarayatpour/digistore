<?php

namespace App\Livewire\Admin\Products\Products\Attributes;

use App\Models\Admin\products\Attribute;
use App\Models\Admin\products\AttributeValue;
use Livewire\Component;

class Create extends Component
{
    public function render()
    {
        $attributes = Attribute::all();
        $values = AttributeValue::all();
        
        return view('livewire.admin.products.products.attributes.create', compact('attributes', 'values'));
    }
}
