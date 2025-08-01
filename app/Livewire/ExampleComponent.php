<?php

namespace App\Livewire;

use App\Livewire\Forms\BookForm;
use App\Models\Book;
use Illuminate\Container\Attributes\CurrentUser;
use Livewire\Attributes\Layout;
use Livewire\Component;

class ExampleComponent extends Component
{
    public BookForm $form;

    protected $listeners = ['$commit'];

    public function delete(int $bookId)
    {
        Book::destroy($bookId);
    }

    public function mount(#[CurrentUser] $user)
    {
        \Illuminate\Support\Facades\Gate::allowIf(is_null($user));
    }

    #[Layout('components.layouts.none')]
    public function render()
    {
        return view('livewire.example-component', [
            'books' => Book::with('country:id,name')->orderBy('id', 'desc')->get(),
        ]);
    }
}