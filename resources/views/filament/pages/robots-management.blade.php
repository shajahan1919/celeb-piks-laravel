<x-filament-panels::page>
    <x-filament::section heading="Crawler rules">
        <p><a class="underline" href="{{ rtrim(config('app.url'), '/') }}/robots.txt" target="_blank" rel="noopener">View public robots.txt</a></p>
        <textarea wire:model="rules" rows="14" class="w-full rounded-lg border-gray-300 dark:bg-gray-900 font-mono"></textarea>
        @error('rules')<p class="text-danger-600">{{ $message }}</p>@enderror
        <x-filament::button wire:click="generate">Generate Robots.txt</x-filament::button>
        <x-filament::button color="gray" wire:click="resetRules">Reset to default</x-filament::button>
    </x-filament::section>
</x-filament-panels::page>
