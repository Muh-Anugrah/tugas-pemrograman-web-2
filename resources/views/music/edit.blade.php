<x-app>
    <x-slot:title>
        {{ $title }}
    </x-slot>

    <form method="POST" action="{{ route('music.update', $music->id) }}">
        @csrf
        <div class="mb-3">
            <label for="title" class="form-label">Judul Lagu</label>
            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                value="{{ old('title', $music->title) }}">
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="artist" class="form-label">Artis</label>
            <input type="text" class="form-control @error('artist') is-invalid @enderror" id="artist" name="artist"
                value="{{ old('artist', $music->artist) }}">
            @error('artist')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="album" class="form-label">Album</label>
            <input type="text" class="form-control @error('album') is-invalid @enderror" id="album" name="album"
                value="{{ old('album', $music->album) }}">
            @error('album')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="genre" class="form-label">Genre</label>
            <input type="text" class="form-control @error('genre') is-invalid @enderror" id="genre" name="genre"
                value="{{ old('genre', $music->genre) }}">
            @error('genre')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="release_year" class="form-label">Tahun Rilis</label>
            <input type="number" class="form-control @error('release_year') is-invalid @enderror" id="release_year"
                name="release_year" value="{{ old('release_year', $music->release_year) }}">
            @error('release_year')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <a class="btn btn-secondary" href="{{ route('music.index') }}" role="button">Kembali</a>
        <button type="submit" class="btn btn-dark">Submit</button>
    </form>
</x-app>