<div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">

    <form wire:submit="saveData" class="space-y-4">
        <flux:field>
            <flux:label>Email</flux:label>
            <flux:input wire:model="form.email" type="email" />
            <flux:description>Este es un ejmeplo</flux:description>
            <flux:error name="form.email" />
        </flux:field>

        <flux:input wire:model="form.name" type="text" label="Ejemplo" description="Este es un ejmeplo" />

        <flux:button type="submit">Enviar</flux:button>
    </form>

    @foreach($users as $user)
        <p>{{ $user['email'] }}</p>
    @endforeach

    <div class="grid auto-rows-min gap-4 md:grid-cols-3">
        <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
            <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
        </div>
        <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
            <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
        </div>
        <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
            <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
        </div>
    </div>
    <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
        <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
    </div>
</div>