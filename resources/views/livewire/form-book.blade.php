<form wire:submit="{{ $this->action }}" class="flex-col space-y-5">

    <flux:field>
        <flux:label>Username</flux:label>
        <flux:input wire:model="form.title" />
        <flux:error name="form.title" />
    </flux:field>

    <flux:field>
        <flux:label>Description</flux:label>
        <flux:input wire:model="form.description" />
        <flux:error name="form.description" />
    </flux:field>

    <div>
        <label for="">Año</label>
        <select wire:model="form.yyyy" name="" id="" class="border-2 border-gray-200">
            <option value="">Selecciona</option>
            @foreach(range(2020, 2030) as $year)
                <option value="{{ $year }}">{{ $year }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="">Pais</label>
        <select wire:model="form.country_id" class="border-2 border-gray-200">
            <option value="">Selecciona</option>
            @foreach($countries as $country)
                <option value="{{ $country->id }}">{{ $country->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="">Publicado</label>
        <select wire:model="form.published" class="border-2 border-gray-200">
            <option :value="true">Si</option>
            <option :value="false">No</option>
        </select>
    </div>
    <div>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-700">
            Guardar informacion
        </button>
    </div>
</form>