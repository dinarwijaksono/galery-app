<?php

namespace App\Livewire\Component;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Navbar extends Component
{
    public function doLogout()
    {
        Auth::logout();

        return redirect('/login');
    }

    public function render()
    {
        return view('livewire.component.navbar');
    }
}
