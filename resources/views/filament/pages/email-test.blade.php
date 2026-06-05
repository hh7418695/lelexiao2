<x-filament-panels::page>
    <form wire:submit="send">
        {{ $this->form }}

        <div class="flex justify-end mt-6">
            <x-filament::button type="submit" color="primary">
                发送测试邮件
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
