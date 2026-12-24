<x-app-layout>
    <x-slot name="header">
        @include('components.header-user')
    </x-slot>

    <div class="flex">
        {{ $slot }}
    </div>

    <x-slot name="footer">
    </x-slot>

</x-app-layout>
