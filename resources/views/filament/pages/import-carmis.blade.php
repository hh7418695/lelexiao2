<x-filament-panels::page>
    <form wire:submit="import">
        {{ $this->form }}

        <div class="flex justify-end mt-6">
            <x-filament::button type="submit" color="success">
                导入卡密
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
