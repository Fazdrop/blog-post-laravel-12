<x-layout :title="$title">
    {{-- The Content of Home --}}
    @for ($i = 1; $i <= 10; $i++)
        <h1>Ini adalah Home Page {{ $i }}</h1>
    @endfor
</x-layout>
