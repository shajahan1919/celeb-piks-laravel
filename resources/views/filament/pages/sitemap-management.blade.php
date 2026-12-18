<x-filament-panels::page>
    <x-filament::section>
        <p>Total URLs: {{ $total }} | Last generated: {{ $modified }}</p>
        <p><a class="underline" href="{{ rtrim(config('app.url'), '/') }}/sitemap.xml" target="_blank" rel="noopener">{{ rtrim(config('app.url'), '/') }}/sitemap.xml</a></p>
        <x-filament::button wire:click="generate" wire:loading.attr="disabled">Generate Sitemap</x-filament::button>
    </x-filament::section>
    <x-filament::section heading="Generated URLs">
        <x-filament::input.wrapper><x-filament::input wire:model.live.debounce.300ms="search" placeholder="Search URLs" /></x-filament::input.wrapper>
        <div class="overflow-x-auto"><table class="w-full text-sm text-left"><thead><tr><th class="p-3">No.</th><th class="p-3">URL</th><th class="p-3">Last modified</th></tr></thead><tbody>
        @foreach($rows as $row)<tr class="border-t"><td class="p-3">{{ $rows->firstItem()+$loop->index }}</td><td class="p-3 break-all"><a class="underline" href="{{ $row['url'] }}" target="_blank" rel="noopener">{{ $row['url'] }}</a></td><td class="p-3">{{ $row['lastmod'] }}</td></tr>@endforeach
        </tbody></table></div>{{ $rows->links() }}
    </x-filament::section>
</x-filament-panels::page>
