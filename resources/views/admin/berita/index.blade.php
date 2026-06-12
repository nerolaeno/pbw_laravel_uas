@extends('layouts.admin')

@section('content')
<div class="page-head">
    <div>
        <h1>Manajemen Berita</h1>
        <p>Kelola berita resmi SMA Cakrawala Nusantara, perbarui informasi, dan pastikan seluruh konten tampil rapi di website.</p>
    </div>
    <a href="{{ route('berita.create') }}" class="action-button">
        <span>+</span>
        <span>Tambah Berita</span>
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="GET" class="panel search-panel">
    <div class="search-row">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <circle cx="11" cy="11" r="6.5" stroke="#667085" stroke-width="1.8"/>
            <path d="M16 16L21 21" stroke="#667085" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari berdasarkan judul atau penulis...">
    </div>
</form>

<div class="panel table-panel">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Penulis</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($beritas as $berita)
                <tr>
                    <td>
                        @if ($berita->gambar)
                            <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="thumb">
                        @else
                            <div class="thumb" style="display:grid;place-items:center;color:#667085;font-size:12px;font-weight:700;">TANPA GAMBAR</div>
                        @endif
                    </td>
                    <td>
                        <div class="table-title">{{ \Illuminate\Support\Str::limit($berita->judul, 42) }}</div>
                        <div class="table-subtitle">{{ \Illuminate\Support\Str::limit(strip_tags($berita->informasi), 82) }}</div>
                    </td>
                    <td>{{ ucfirst($berita->kategori) }}</td>
                    <td>{{ $berita->author }}</td>
                    <td>{{ \Illuminate\Support\Carbon::parse($berita->tanggal_terbit)->format('d M Y') }}</td>
                    <td>
                        <span class="badge {{ $berita->gambar ? 'badge-primary' : 'badge-warm' }}">
                            {{ $berita->gambar ? 'Sudah Terbit' : 'Perlu Gambar' }}
                        </span>
                    </td>
                    <td>
                        <div class="table-actions">
                            <a href="{{ route('berita.edit', $berita->id) }}" class="mini-button">Ubah</a>
                            <form action="{{ route('berita.destroy', $berita->id) }}" method="POST" onsubmit="return confirm('Yakin hapus berita ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="mini-button mini-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="padding:44px 24px;text-align:center;color:#667085;">
                        Belum ada berita. Klik tombol <strong>Tambah Berita</strong> untuk mulai mengisi portal.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="table-footer">
        <div>
            Menampilkan {{ $beritas->count() }} dari total {{ $beritas->total() }} berita
        </div>
        <div class="pager">
            @if ($beritas->onFirstPage())
                <span class="button-secondary" style="opacity:.55;">Sebelumnya</span>
            @else
                <a class="button-secondary" href="{{ $beritas->previousPageUrl() }}{{ $search ? '&search=' . urlencode($search) : '' }}">Sebelumnya</a>
            @endif

            @if ($beritas->hasMorePages())
                <a class="button-primary" href="{{ $beritas->nextPageUrl() }}{{ $search ? '&search=' . urlencode($search) : '' }}">Berikutnya</a>
            @else
                <span class="button-primary" style="opacity:.55;">Berikutnya</span>
            @endif
        </div>
    </div>
</div>
@endsection
