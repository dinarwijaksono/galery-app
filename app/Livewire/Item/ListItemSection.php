<?php

namespace App\Livewire\Item;

use Livewire\Component;

class ListItemSection extends Component
{
    public function doShowFormUpload()
    {
        $this->dispatch('do-set-open')->to(UploadFileForm::class);
    }

    public function render()
    {
        return view('livewire.item.list-item-section');
    }
}
