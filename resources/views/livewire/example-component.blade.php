<div class="p-10">

  <livewire:form-book action="save" />

    <div class="flex-col space-y-5">
        @foreach($books as $book)
            <div class="p-4 bg-amber-50 space-x-2">
                <span>{{ $book->title }}</span>
                <span>{{ $book->country->name }}</span>
                <a href="{{ route('book.edit', $book) }}" class="bg-blue-500 text-white hover:bg-blue-800 px-2 py-1-5">
                    {{ route('book.edit', $book) }}
                </a>
                <button class="bg-red-500 text-white hover:bg-red-800 px-2 py-1-5" wire:click="delete({{ $book->id }})" type="button">
                    Eliminar
                </button>
            </div>
        @endforeach
    </div>
</div>
