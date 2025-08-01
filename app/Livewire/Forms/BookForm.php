<?php

namespace App\Livewire\Forms;

use App\Models\Book;
use Livewire\Attributes\Validate;
use Livewire\Form;

class BookForm extends Form
{
    #[Validate('required|string|min:3|max:100')]
    public string $title = '';

    #[Validate('required|string|min:1|max:100')]
    public string $description = '';

    #[Validate('required|int')]
    public ?int $yyyy;

    #[Validate('required|int|exists:countries,id')]
    public ?int $country_id;

    #[Validate('required|boolean')]
    public ?bool $published;

    public function save()
    {
        Book::create([
            'country_id' => $this->country_id,
            'title' => $this->title,
            'description' => $this->description,
            'yyyy' => $this->yyyy,
            'published' => $this->published,
        ]);

        $this->reset(['title', 'description', 'yyyy', 'country_id', 'published']);
    }

    public function udpate(Book $book): void
    {
        $book->title = $this->title;
        $book->description = $this->description;
        $book->yyyy = $this->yyyy;
        $book->country_id = $this->country_id;
        $book->published = $this->published;

        $book->save();
    }
}
