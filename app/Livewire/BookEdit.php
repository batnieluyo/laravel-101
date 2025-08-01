<?php

namespace App\Livewire;

use App\Models\Book;
use Livewire\Attributes\Layout;
use Livewire\Component;

class BookEdit extends Component
{
    public Book $book;

    #[Layout('components.layouts.none')]
    public function render()
    {
        return view('livewire.book-edit');
    }
}
