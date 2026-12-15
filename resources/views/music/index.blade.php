<x-app>
    <x-slot:title>
        {{ $title }}
    </x-slot>

    @if(session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <a class="btn btn-dark mb-3" href="{{ route('music.create') }}" role="button">Tambah Koleksi Musik</a>

    <table class="table table-bordered border-dark table-hover">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Judul Lagu</th>
                <th scope="col">Artis</th>
                <th scope="col">Album</th>
                <th scope="col">Genre</th>
                <th scope="col">Tahun Rilis</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($musics as $music)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $music->title }}</td>
                    <td>{{ $music->artist }}</td>
                    <td>{{ $music->album }}</td>
                    <td>{{ $music->genre }}</td>
                    <td>{{ $music->release_year }}</td>
                    <td>
                        <a class="btn btn-secondary btn-sm" href="{{ route('music.edit', $music) }}" role="button">Edit</a>
                        <form method="POST" action="{{ route('music.destroy', $music) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-app>