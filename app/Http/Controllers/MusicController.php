<?php

namespace App\Http\Controllers;

use App\Models\Music;
use Illuminate\Http\Request;

class MusicController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('music.index', [
            'title' => 'Koleksi Musik',
            'musics' => Music::latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('music.create', [
            'title' => 'Tambah Koleksi Musik',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'title' => 'required',
                'artist' => 'required',
                'album' => 'required',
                'genre' => 'required',
                'release_year' => 'required',
            ],
            [
                'title.required'        => 'Judul lagu wajib di input',
                'artist.required'       => 'Artis wajib di input',
                'album.required'        => 'Album wajib di input',
                'genre.required'        => 'Genre wajib di input',
                'release_year.required' => 'Tahun rilis wajib di input',
            ]
        );

        Music::create($validated);

        return to_route('music.index')->withSuccess('Data koleksi musik berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Music $music)
    {
        return view('music.edit', [
            'title' => 'Edit Koleksi Musik',
            'music' => $music,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Music $music)
    {
        $validated = $request->validate(
            [
                'title' => 'required',
                'artist' => 'required',
                'album' => 'required',
                'genre' => 'required',
                'release_year' => 'required',
            ],
            [
                'title.required'        => 'Judul lagu wajib di input',
                'artist.required'       => 'Artis wajib di input',
                'album.required'        => 'Album wajib di input',
                'genre.required'        => 'Genre wajib di input',
                'release_year.required' => 'Tahun rilis wajib di input',
            ]
        );

        $music->update($validated);

        return to_route('music.index')->withSuccess('Data koleksi musik berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Music $music)
    {
        $music->delete();

        return to_route('music.index')->withSuccess('Data koleksi musik berhasil dihapus');
    }
}