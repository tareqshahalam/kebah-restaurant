<x-filament-panels::page>
    <form wire:submit="save" class="space-y-6">
        {{ $this->form }}

        <div class="kb-save-bar">
            <x-filament::button type="submit" size="xl" icon="heroicon-o-check">
                Save changes
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
