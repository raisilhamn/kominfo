<?php

namespace App\Livewire\Api;

use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('API Documentation')]
class Docs extends Component
{
    public function render()
    {
        return view('livewire.api.docs')
            ->layout('layouts.app');
    }
}
