<?php

namespace App\Livewire;

use App\Livewire\Forms\BookForm;
use App\Models\Book;
use App\Models\Country;
use Livewire\Component;

class FormBook extends Component
{
    public ?Book $book;
    public BookForm $form;

    public string $action = 'save';

    public function mount()
    {
        $this->form->fill($this->book ?? []);
    }

    public function save()
    {
        $this->form->validate();
        $this->form->save();

        $this->dispatch('$commit');
    }

    public function update()
    {
        $this->form->validate();
        $this->form->udpate($this->book);
    }

    public function render()
    {
        return view('livewire.form-book', [
            'countries' => Country::select(['id', 'name'])->get(),
        ]);
    }
}
