<?php

namespace App\Livewire;

use Livewire\Component;

class ImageGallery extends Component
{
    public $message = 'Livewire is connected!';

    public function render()
    {
        return view('livewire.image-gallery');
    }
}