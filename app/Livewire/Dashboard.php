<?php

namespace App\Http\Livewire;

use Livewire\Component;

class Dashboard extends Component
{
    public function goToAbout()
    {
        return redirect()->route('about');
    }

    public function goToCrud()
    {
        return redirect()->route('crud');
    }

    public function render()
    {
        return view('livewire.dashboard');
    }
}
