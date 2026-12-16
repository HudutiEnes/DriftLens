<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-ink leading-tight">
                {{ __('Dashboard') }}
            </h2>
            <span
                class="inline-flex items-center gap-2 text-xs font-medium text-accent bg-accent/10 border border-accent/25 px-2.5 py-1 rounded-full">
                <span class="h-1.5 w-1.5 rounded-full bg-accent"></span>
                DriftLens
            </span>
        </div>
    </x-slot>

    <div class="bg-base2 border border-borderline overflow-hidden shadow-lg shadow-black/30 rounded-xl">
        <div class="p-6 text-ink">
            {{ __("You're logged in!") }}
        </div>
    </div>
</x-app-layout>
