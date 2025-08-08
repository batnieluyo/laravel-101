<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;

class DemoForm extends Form
{
    #[Validate('required|email|min:3|max:100')]
    public string $email = '';

    #[Validate('required|string|min:3|max:100')]
    public string $name = '';

    public function save(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
        ];
    }

}
