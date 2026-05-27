<x-app-layout>
    <x-slot name="header">
        <h1 class="h4 mb-0">{{ __('Dashboard') }}</h1>
    </x-slot>

    <div class="container py-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="mb-0 text-secondary">{{ __("You're logged in!") }}</p>
            </div>
        </div>
    </div>
</x-app-layout>
