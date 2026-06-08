<x-layout>
    <x-slot name="title">
        Welcome
    </x-slot>
    <x-slot name="content">
        <p>Welcome to the about page</p>
    </x-slot>
    {{ $slot ?? 'No content provided' }}
</x-layout>
