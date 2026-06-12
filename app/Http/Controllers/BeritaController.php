<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    public function home()
    {
        $search = request('search');
        $kategori = request('kategori');

        $beritas = Berita::when($search, function ($query, $search) {
            return $query->where(function ($subQuery) use ($search) {
                $subQuery->where('judul', 'like', "%{$search}%")
                ->orWhere('kategori', 'like', "%{$search}%")
                ->orWhere('informasi', 'like', "%{$search}%")
                ->orWhere('author', 'like', "%{$search}%");
            });
        })->when($kategori, function ($query, $kategori) {
            return $query->where('kategori', $kategori);
        })->latest()->get();

        return view('home', compact('beritas', 'search', 'kategori'));
    }

    public function publicIndex()
    {
        $search = request('search');
        $kategori = request('kategori');

        $beritas = Berita::when($search, function ($query, $search) {
            return $query->where(function ($subQuery) use ($search) {
                $subQuery->where('judul', 'like', "%{$search}%")
                ->orWhere('kategori', 'like', "%{$search}%")
                ->orWhere('informasi', 'like', "%{$search}%")
                ->orWhere('author', 'like', "%{$search}%");
            });
        })->when($kategori, function ($query, $kategori) {
            return $query->where('kategori', $kategori);
        })->latest()->paginate(9)->withQueryString();

        return view('berita.index', compact('beritas', 'search', 'kategori'));
    }

    public function show(Berita $berita)
    {
        $relatedBeritas = Berita::whereKeyNot($berita->id)
            ->latest()
            ->take(3)
            ->get();

        return view('berita.show', compact('berita', 'relatedBeritas'));
    }

    public function index(Request $request)
    {
        $search = $request->search;

        $beritas = Berita::when($search, function ($query, $search) {
            return $query->where('judul', 'like', "%$search%")
                ->orWhere('kategori', 'like', "%$search%")
                ->orWhere('author', 'like', "%$search%");
        })->latest()->paginate(5);

        return view('admin.berita.index', compact('beritas', 'search'));
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'kategori' => 'required|in:prestasi,kegiatan,pengumuman',
            'informasi' => 'required',
            'author' => 'required',
            'tanggal_terbit' => 'required|date',
            'gambar' => 'nullable|array',
            'gambar.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $gambar = null;
        $gambarLainnya = [];

        if ($request->hasFile('gambar')) {
            $storedImages = collect($request->file('gambar'))
                ->map(fn ($file) => $file->store('berita', 'public'))
                ->values()
                ->all();

            $gambar = $storedImages[0] ?? null;
            $gambarLainnya = array_slice($storedImages, 1);
        }

        Berita::create([
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'informasi' => $request->informasi,
            'author' => $request->author,
            'tanggal_terbit' => $request->tanggal_terbit,
            'gambar' => $gambar,
            'gambar_lainnya' => $gambarLainnya,
        ]);

        return redirect()->route('berita.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(Berita $berita)
    {
        return view('admin.berita.edit', compact('berita'));
    }

    public function update(Request $request, Berita $berita)
    {
        $request->validate([
            'judul' => 'required',
            'kategori' => 'required|in:prestasi,kegiatan,pengumuman',
            'informasi' => 'required',
            'author' => 'required',
            'tanggal_terbit' => 'required|date',
            'gambar' => 'nullable|array',
            'gambar.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $gambar = $berita->gambar;
        $gambarLainnya = $berita->gambar_lainnya ?? [];

        if ($request->hasFile('gambar')) {
            $storedImages = collect($request->file('gambar'))
                ->map(fn ($file) => $file->store('berita', 'public'))
                ->values()
                ->all();

            if (!$gambar && count($storedImages)) {
                $gambar = array_shift($storedImages);
            }

            $gambarLainnya = array_values(array_merge($gambarLainnya, $storedImages));
        }

        $berita->update([
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'informasi' => $request->informasi,
            'author' => $request->author,
            'tanggal_terbit' => $request->tanggal_terbit,
            'gambar' => $gambar,
            'gambar_lainnya' => $gambarLainnya,
        ]);

        return redirect()->route('berita.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Berita $berita)
    {
        foreach ($berita->semua_gambar as $image) {
            Storage::disk('public')->delete($image);
        }

        $berita->delete();

        return redirect()->route('berita.index')->with('success', 'Berita berhasil dihapus.');
    }
}
