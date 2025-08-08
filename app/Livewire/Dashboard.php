<?php

namespace App\Livewire;

use App\Livewire\Forms\DemoForm;
use App\Models\Book;
use Livewire\Component;

class Dashboard extends Component
{
    public DemoForm $form;

    public array $users = [];

    public function saveData()
    {
        $this->form->validate();
        sleep(5);
        $data = $this->form->save();
        $this->users[] = $data;
        $this->form->reset();
    }

    public function render()
    {
        return view('livewire.dashboard', [
            'saludo' => 'Hola mundo',
            'books' => Book::all(),
        ]);
    }
}
