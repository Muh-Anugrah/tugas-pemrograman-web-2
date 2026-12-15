<x-app>
    <x-slot:title>
        {{ $title }}
    </x-slot>

    <a class="btn btn-secondary" href="{{ route('music.index') }}" role="button">Kembali ke Daftar Musik</a>
</x-app>
